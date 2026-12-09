<?php
declare(strict_types=1);

namespace Mock;

/**
 * /_mock/* — test-control API (not part of FieldRoutes). No auth; local use only.
 *
 *   GET    /_mock                                   status, config, entity counts, keys
 *   POST   /_mock/reset?seed=1337&scale=1           wipe and reseed
 *   GET    /_mock/keys                              list API keys
 *   POST   /_mock/keys                              create/replace a key (JSON body, see README)
 *   DELETE /_mock/keys/{authKey}
 *   POST   /_mock/usage/reset                       clear rate-limit counters
 *   GET    /_mock/requests?limit=50                 recent request log
 *   GET    /_mock/records/{entity}/{id}             raw stored record
 *   PUT    /_mock/records/{entity}/{id}             upsert raw record (JSON body, merged)
 *   DELETE /_mock/records/{entity}/{id}
 *   POST   /_mock/customers/{id}/delete             FieldRoutes-style soft delete (negates officeID)
 *   GET    /_mock/swagger.json                      cached legacy Swagger spec
 *   GET    /_mock/schema.json                       entity schema the mock runs on
 */
final class Admin
{
    public static function handle(string $method, array $parts, array $body): void
    {
        if (!Config::adminEnabled()) {
            Http::json(['success' => false, 'errorMessage' => 'Admin API disabled (MOCK_ADMIN=0)'], 404);
            return;
        }
        try {
            $r = self::route($method, $parts, $body);
            Http::json(['success' => true] + $r);
        } catch (ApiError $e) {
            Http::json(['success' => false, 'errorMessage' => $e->getMessage()], $e->status);
        }
    }

    private static function route(string $method, array $p, array $body): array
    {
        $pdo = Db::pdo();
        $head = $p[0] ?? '';
        switch (true) {
            case $head === '':
                $counts = $pdo->query('SELECT entity, COUNT(*) n FROM records GROUP BY entity ORDER BY entity')->fetchAll(\PDO::FETCH_KEY_PAIR);
                return [
                    'service' => 'mockroutes', 'now' => date('Y-m-d H:i:s T'),
                    'seed' => Db::meta('seed'), 'scale' => Db::meta('scale'), 'seededAt' => Db::meta('seeded_at'),
                    'config' => [
                        'MOCK_DB_PATH' => Config::dbPath(), 'MOCK_SEARCH_LIMIT' => Config::searchLimit(), 'MOCK_GET_LIMIT' => Config::getLimit(),
                        'MOCK_REJECT_GET' => Config::rejectGet(), 'MOCK_LEGACY_AUTH' => Config::legacyAuthErrors(),
                        'MOCK_LATENCY_MS' => Config::latencyMs(), 'MOCK_FAIL_RATE' => Config::failRate(),
                    ],
                    'counts' => array_map('intval', $counts),
                    'keys' => self::keys(),
                ];

            case $head === 'reset' && $method === 'POST':
                $seed = (int)($_GET['seed'] ?? $body['seed'] ?? Config::seed());
                $scale = (float)($_GET['scale'] ?? $body['scale'] ?? Config::scale());
                $stats = Seeder::run($seed, $scale);
                return ['seed' => $seed, 'scale' => $scale, 'counts' => $stats];

            case $head === 'keys' && $method === 'GET':
                return ['keys' => self::keys()];

            case $head === 'keys' && $method === 'POST':
                if (empty($body['authKey']) || empty($body['authToken'])) {
                    throw new ApiError('authKey and authToken are required', 400);
                }
                Seeder::saveKey($body);
                return ['keys' => self::keys()];

            case $head === 'keys' && $method === 'DELETE' && isset($p[1]):
                $pdo->prepare('DELETE FROM api_keys WHERE auth_key = ?')->execute([$p[1]]);
                return ['keys' => self::keys()];

            case $head === 'usage' && ($p[1] ?? '') === 'reset':
                $pdo->exec("UPDATE request_log SET kind = 'none'");
                return ['message' => 'rate-limit counters cleared'];

            case $head === 'requests':
                $limit = min(1000, max(1, (int)($_GET['limit'] ?? 50)));
                $rows = $pdo->query("SELECT id, datetime(ts, 'unixepoch', 'localtime') AS at_utc, ts, limit_key, kind, method, endpoint, action, status, success, params, error
                    FROM request_log ORDER BY id DESC LIMIT $limit")->fetchAll();
                foreach ($rows as &$r) {
                    $r['at'] = date('Y-m-d H:i:s', (int)$r['ts']);
                    unset($r['at_utc'], $r['ts']);
                    $r['params'] = json_decode((string)$r['params'], true);
                }
                return ['requests' => $rows];

            case $head === 'records' && isset($p[1], $p[2]):
                [$entity, $id] = [$p[1], (int)$p[2]];
                if (!Schema::has($entity)) {
                    throw new ApiError("Unknown entity {$entity}", 404);
                }
                if ($method === 'GET') {
                    $row = Db::find($entity, $id);
                    if ($row === null) {
                        throw new ApiError('not found', 404);
                    }
                    return ['record' => $row];
                }
                if ($method === 'DELETE') {
                    return ['deleted' => Db::delete($entity, $id)];
                }
                $row = array_merge(Db::find($entity, $id) ?? [], $body, [Schema::pk($entity) => $id]);
                Db::save($entity, $id, $row);
                return ['record' => $row];

            case $head === 'customers' && isset($p[1]) && ($p[2] ?? '') === 'delete' && $method === 'POST':
                return ['affected' => Seeder::softDeleteCustomer((int)$p[1])];

            case $head === 'swagger.json':
                return ['spec' => json_decode((string)file_get_contents(MOCK_ROOT . '/reference/swagger.json'), true)];

            case $head === 'schema.json':
                return ['schema' => Schema::all()];
        }
        throw new ApiError('Unknown admin route', 404);
    }

    private static function keys(): array
    {
        $rows = Db::pdo()->query('SELECT * FROM api_keys ORDER BY auth_key')->fetchAll();
        foreach ($rows as &$r) {
            $r['office_ids'] = json_decode($r['office_ids'], true);
            $r['endpoints'] = $r['endpoints'] ? json_decode($r['endpoints'], true) : null;
        }
        return $rows;
    }
}
