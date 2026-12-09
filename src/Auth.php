<?php
declare(strict_types=1);

namespace Mock;

/**
 * API key validation, office scoping and rate limiting.
 *
 * Behavior (KB "Things to Know" + 10.6 release notes):
 *  - Credentials via headers (authenticationKey / authenticationToken) or params.
 *  - Missing -> 401. Invalid / expired / endpoint not allowed -> 403. Always a real
 *    status code since 10.6 (MOCK_LEGACY_AUTH=1 restores 200 + success:false).
 *  - Per-key (or per key-group) read/write limits, per minute and per Pacific day.
 *    Over the limit -> HTTP 429.
 *  - Standard keys see their offices; global keys see every office but default to the
 *    key's fallback office (usually 1) when officeIDs / officeID is omitted.
 */
final class Auth
{
    public static function authenticate(Context $ctx, array $headers): void
    {
        $h = array_change_key_case($headers, CASE_LOWER);
        $key = $h['authenticationkey'] ?? ($ctx->params['authenticationKey'] ?? null);
        $token = $h['authenticationtoken'] ?? ($ctx->params['authenticationToken'] ?? null);
        $legacy = Config::legacyAuthErrors();

        if ($key === null || $key === '' || $token === null || $token === '') {
            throw new ApiError('Authentication failed. authenticationKey and authenticationToken are required.', 401, !$legacy);
        }
        $st = Db::pdo()->prepare('SELECT * FROM api_keys WHERE auth_key = ?');
        $st->execute([(string)$key]);
        $row = $st->fetch();
        if (!$row || !hash_equals($row['auth_token'], (string)$token)) {
            throw new ApiError('Authentication failed. Invalid authenticationKey or authenticationToken.', 403, !$legacy);
        }
        if ($row['expires_at'] !== null && $row['expires_at'] !== '' && $row['expires_at'] < date('Y-m-d H:i:s')) {
            throw new ApiError('Authentication failed. This API key has expired.', 403, !$legacy);
        }
        $ctx->key = $row;
        $endpoints = $row['endpoints'] ? json_decode($row['endpoints'], true) : null;
        if (is_array($endpoints) && !in_array($ctx->endpoint, $endpoints, true)) {
            throw new ApiError("This API key does not have access to the {$ctx->endpoint} endpoint.", 403, !$legacy);
        }
        if ($row['read_only'] && !Schema::isRead($ctx->action)) {
            throw new ApiError("This API key is read only and cannot perform {$ctx->action}.", 403, !$legacy);
        }
    }

    // ---- offices ----------------------------------------------------------

    /** Every office this key may touch. */
    public static function keyOffices(array $key): array
    {
        $ids = json_decode($key['office_ids'] ?: '[]', true) ?: [];
        if ($key['key_type'] === 'global' || !$ids) {
            $st = Db::pdo()->query("SELECT id FROM records WHERE entity = 'office' ORDER BY id");
            $ids = array_map('intval', $st->fetchAll(\PDO::FETCH_COLUMN));
        }
        return array_values(array_map('intval', $ids));
    }

    /**
     * Offices a read is scoped to. officeIDs: 0 = all, list = intersection,
     * omitted = all key offices (standard) or the fallback office (global).
     */
    public static function readOffices(Context $ctx, bool $forGet = false): array
    {
        $all = self::keyOffices($ctx->key);
        $raw = $ctx->params['officeIDs'] ?? null;
        if ($raw === null || $raw === '') {
            if ($ctx->key['key_type'] === 'global' && !$forGet) {
                return [(int)$ctx->key['fallback_office']];
            }
            return $all;
        }
        $wanted = Query::idList($raw);
        if ($wanted === [0] || in_array(0, $wanted, true)) {
            return $all;
        }
        return array_values(array_intersect($all, $wanted));
    }

    /** The single office a write targets (officeID), with the fallback-office quirk. */
    public static function writeOffice(Context $ctx): int
    {
        $all = self::keyOffices($ctx->key);
        $raw = $ctx->params['officeID'] ?? null;
        if ($raw === null || $raw === '') {
            return $ctx->key['key_type'] === 'global' ? (int)$ctx->key['fallback_office'] : ($all[0] ?? 1);
        }
        $office = (int)$raw;
        if (!in_array($office, $all, true)) {
            throw new ApiError("Office {$office} is not accessible with this API key.", 403);
        }
        return $office;
    }

    // ---- rate limits ------------------------------------------------------

    private static function limitKey(array $key): string
    {
        return $key['key_group'] ?: $key['auth_key'];
    }

    /** Limits for a key; grouped keys share the sum of every member's limits. */
    private static function limits(array $key): array
    {
        $cols = ['limit_read_minute', 'limit_read_day', 'limit_write_minute', 'limit_write_day'];
        if ($key['key_group']) {
            $st = Db::pdo()->prepare('SELECT SUM(limit_read_minute) limit_read_minute, SUM(limit_read_day) limit_read_day,
                SUM(limit_write_minute) limit_write_minute, SUM(limit_write_day) limit_write_day FROM api_keys WHERE key_group = ?');
            $st->execute([$key['key_group']]);
            $key = $st->fetch();
        }
        return array_map('intval', array_intersect_key($key, array_flip($cols)));
    }

    private static function counts(string $limitKey): array
    {
        $pdo = Db::pdo();
        $day = date('Y-m-d');
        $st = $pdo->prepare("SELECT kind, COUNT(*) c, SUM(ts > ?) m FROM request_log WHERE limit_key = ? AND day = ? AND kind IN ('read','write') GROUP BY kind");
        $st->execute([microtime(true) - 60, $limitKey, $day]);
        $c = ['read' => [0, 0], 'write' => [0, 0]];
        foreach ($st as $r) {
            $c[$r['kind']] = [(int)$r['c'], (int)$r['m']];
        }
        return $c;
    }

    /** Throws 429 when the request would exceed a limit; fills tokenUsage/tokenLimits. */
    public static function checkRate(Context $ctx): void
    {
        $lim = self::limits($ctx->key);
        $c = self::counts(self::limitKey($ctx->key));
        $kind = Schema::isRead($ctx->action) ? 'read' : 'write';
        $ctx->limits = [
            'limitReadRequestsPerMinute' => $lim['limit_read_minute'],
            'limitReadRequestsPerDay' => $lim['limit_read_day'],
            'limitWriteRequestsPerMinute' => $lim['limit_write_minute'],
            'limitWriteRequestsPerDay' => $lim['limit_write_day'],
        ];
        $setUsage = function (int $add) use ($ctx, $c, $kind) {
            $r = $c['read'];
            $w = $c['write'];
            if ($kind === 'read') {
                $r[0] += $add;
                $r[1] += $add;
            } else {
                $w[0] += $add;
                $w[1] += $add;
            }
            $ctx->usage = [
                'requestsReadToday' => $r[0],
                'requestsWriteToday' => $w[0],
                'requestsReadInLastMinute' => $r[1],
                'requestsWriteInLastMinute' => $w[1],
            ];
        };
        [$day, $minute] = $c[$kind];
        if ($minute >= $lim["limit_{$kind}_minute"]) {
            $setUsage(0);
            throw new ApiError("You have reached the maximum number of {$kind} requests per minute. Please wait and try again.", 429, true);
        }
        if ($day >= $lim["limit_{$kind}_day"]) {
            $setUsage(0);
            throw new ApiError("You have reached the maximum number of {$kind} requests per day.", 429, true);
        }
        $setUsage(1);
    }

    public static function log(Context $ctx, int $status, bool $success, ?string $error): void
    {
        try {
            $counted = $ctx->key !== null && $status !== 429 && $status !== 401 && $status !== 403;
            $params = $ctx->params;
            unset($params['authenticationToken']);
            Db::pdo()->prepare('INSERT INTO request_log(ts, day, limit_key, kind, method, endpoint, action, status, success, params, error)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute([
                microtime(true), date('Y-m-d'),
                $ctx->key ? self::limitKey($ctx->key) : null,
                $counted ? (Schema::isRead($ctx->action) ? 'read' : 'write') : 'none',
                $ctx->method, $ctx->endpoint, $ctx->action, $status, $success ? 1 : 0,
                json_encode($params), $error,
            ]);
        } catch (\Throwable) {
            // logging must never break a response
        }
    }
}
