<?php
declare(strict_types=1);

namespace Mock;

/**
 * /api/{endpoint}/{action} dispatcher.
 */
final class Api
{
    /** Primary-key floors for new records, so created IDs look like production IDs. */
    private const ID_FLOORS = ['customer' => 10000, 'subscription' => 20000, 'appointment' => 50000, 'payment' => 70000, 'employee' => 100, 'door' => 300000];

    public static function handle(Context $ctx, array $headers): void
    {
        $status = 200;
        $success = false;
        $error = null;
        try {
            if (!Schema::has($ctx->endpoint) && $ctx->endpoint !== 'documentation') {
                throw new ApiError('INVALID REQUEST!! badEndpoint', 404, true);
            }
            if ($ctx->method !== 'POST' && Config::rejectGet()) {
                throw new ApiError("INVALID REQUEST!! {$ctx->method} is not supported. Use POST.", 405);
            }
            Auth::authenticate($ctx, $headers);
            Auth::checkRate($ctx);
            if (Config::failRate() > 0 && random_int(1, 100) <= Config::failRate()) {
                throw new ApiError('An unexpected error occurred. (MOCK_FAIL_RATE)', 500, true);
            }
            $payload = self::dispatch($ctx);
            $success = true;
            Http::envelope($ctx, true, $payload);
        } catch (ApiError $e) {
            $error = $e->getMessage();
            $status = ($e->alwaysReal || $ctx->wantsStatusCodes()) ? $e->status : 200;
            Http::envelope($ctx, false, [], $error, $status);
        } catch (\Throwable $e) {
            $error = 'Internal error: ' . $e->getMessage();
            $status = 500;
            Http::envelope($ctx, false, [], $error, 500);
        }
        Auth::log($ctx, $status, $success, $error);
    }

    private static function dispatch(Context $ctx): array
    {
        $e = $ctx->endpoint;
        $a = $ctx->action;
        if ($e === 'documentation') {
            return self::documentation($ctx);
        }
        $actions = Schema::actions($e);
        if (!array_key_exists($a, $actions)) {
            throw new ApiError('INVALID REQUEST!! badAction', 400);
        }
        // Warn about params the action doesn't document (search computes its own list).
        if ($a !== 'search') {
            self::collectIgnored($ctx, $e, $actions[$a]);
        }
        return match ($a) {
            'search' => self::search($ctx, $e),
            'get' => self::getBulk($ctx, $e),
            '[id]' => self::getSingle($ctx, $e),
            'create' => Writes::create($ctx, $e),
            'update' => Writes::update($ctx, $e),
            'delete' => Writes::delete($ctx, $e),
            default => Writes::special($ctx, $e, $a),
        };
    }

    private static function collectIgnored(Context $ctx, string $entity, array $documented): void
    {
        $fields = Schema::fields($entity);
        $def = Schema::get($entity);
        foreach (array_keys($ctx->params) as $p) {
            $p = (string)$p;
            if (in_array($p, $documented, true) || isset($fields[$p]) || str_starts_with($p, 'include')
                || in_array($p, ['authenticationKey', 'authenticationToken', 'httpStatusCodes', 'officeID', 'officeIDs', $def['getParam'], $def['idsKey'], 'id'], true)) {
                continue;
            }
            $ctx->ignored[] = $p;
        }
    }

    // ---- reads --------------------------------------------------------------

    private static function search(Context $ctx, string $entity): array
    {
        $def = Schema::get($entity);
        $ids = Query::search($ctx, $entity);
        $out = ['count' => count($ids), $def['idsKey'] => $ids, 'propertyName' => $def['idsKey']];
        if ($ctx->flag('includeData')) {
            $limit = Config::getLimit();
            $rows = Db::findMany($entity, array_slice($ids, 0, $limit));
            $out[$def['idsKey'] . 'NoDataExported'] = array_slice($ids, $limit);
            $out[$def['plural']] = Render::many($ctx, $entity, $rows);
            $out['propertyNameData'] = $def['plural'];
        }
        return $out;
    }

    /** Records visible to this key: abs(officeID) in scope, so deleted (negative) rows still resolve. */
    private static function visible(Context $ctx, string $entity, array $rows): array
    {
        $fields = Schema::fields($entity);
        if (!isset($fields['officeID']) && $entity !== 'office') {
            return $rows;
        }
        $offices = Auth::readOffices($ctx, true);
        $offices[] = -1; // global rows (teams, service types...)
        return array_filter($rows, function ($r) use ($entity, $offices) {
            $o = (int)($entity === 'office' ? $r['officeID'] : ($r['officeID'] ?? 0));
            return in_array(abs($o), $offices, true) || in_array($o, $offices, true) || $o === 0;
        });
    }

    private static function getBulk(Context $ctx, string $entity): array
    {
        $def = Schema::get($entity);
        $raw = $ctx->params[$def['getParam']] ?? $ctx->params[$def['idsKey']] ?? null;
        if ($raw === null || $raw === '') {
            throw new ApiError("{$def['getParam']} is required.", 400);
        }
        // 10.6: at most 1,000 rows, no exceptions. Extra IDs are dropped silently.
        $ids = array_slice(Query::idList($raw), 0, Config::getLimit());
        $rows = self::visible($ctx, $entity, Db::findMany($entity, $ids));
        $records = Render::many($ctx, $entity, $rows);
        return ['count' => count($records), $def['plural'] => $records, 'propertyName' => $def['plural']];
    }

    private static function getSingle(Context $ctx, string $entity): array
    {
        $id = (int)($ctx->params['id'] ?? 0);
        $row = Db::find($entity, $id);
        if ($row === null || !self::visible($ctx, $entity, [$row])) {
            throw new ApiError("No {$entity} found with ID {$id}.", 404);
        }
        return ['count' => 1, $entity => Render::one($ctx, $entity, $row), 'propertyName' => $entity];
    }

    private static function documentation(Context $ctx): array
    {
        $spec = json_decode((string)file_get_contents(MOCK_ROOT . '/reference/swagger.json'), true);
        return match ($ctx->action) {
            'swagger' => ['result' => $spec, 'propertyName' => 'result'],
            'schema' => ['result' => $spec['definitions'] ?? [], 'propertyName' => 'result'],
            'usage' => ['result' => Schema::all(), 'propertyName' => 'result'],
            default => throw new ApiError('INVALID REQUEST', 400),
        };
    }

    public static function idFloor(string $entity): int
    {
        return self::ID_FLOORS[$entity] ?? 1;
    }
}
