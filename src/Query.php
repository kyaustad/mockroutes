<?php
declare(strict_types=1);

namespace Mock;

/**
 * Translates FieldRoutes search parameters into SQL over records.data.
 *
 * Every filter accepts a simple value (=) or a query object
 *   {"operator": ">", "value": ...}
 * with operators = != > < >= <= IN, NOT IN, BETWEEN, LIKE, STARTSWITH, ENDSWITH, CONTAINS.
 * Values may arrive as JSON (body), as a JSON string inside a query-string param
 * (what ai-backend sends: dateUpdated=%7B%22operator%22...), as a PHP array
 * (officeIDs[]=1&officeIDs[]=2), or as a comma list for ID params (officeIDs=1,2).
 *
 * Unrecognized params are not rejected: they go to ignoredParams and filter nothing.
 */
final class Query
{
    /** Params consumed elsewhere; never filters, never "ignored". */
    private const RESERVED = [
        'authenticationKey', 'authenticationToken', 'includeData', 'httpStatusCodes', 'officeIDs',
        'searchDistance', 'centerLat', 'centerLng',
    ];

    /** Entities whose officeID -1 means "global, every office" (not "deleted"). */
    private const GLOBAL_OFFICE_ENTITIES = [
        'team', 'serviceType', 'cancellationReason', 'genericFlag', 'product', 'customerSource',
        'region', 'appointmentCancellationReason', 'appointmentRescheduleReason', 'reserviceReason',
    ];

    private const OPERATORS = ['=', '!=', '<>', '>', '<', '>=', '<=', 'IN', 'NOT IN', 'BETWEEN', 'LIKE', 'STARTSWITH', 'ENDSWITH', 'CONTAINS'];

    /** Decode a raw param value: JSON strings become arrays, everything else passes through. */
    public static function decode($v)
    {
        if (is_string($v)) {
            $t = trim($v);
            if ($t !== '' && ($t[0] === '{' || $t[0] === '[')) {
                $d = json_decode($t, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $d;
                }
            }
        }
        return $v;
    }

    /** Normalize an ID-ish param (scalar, "1,2,3", "[1,2]", array) into ints. */
    public static function idList($raw): array
    {
        $v = self::decode($raw);
        if (is_array($v) && isset($v['value'])) {
            $v = $v['value'];
        }
        if (!is_array($v)) {
            $v = explode(',', (string)$v);
        }
        $out = [];
        array_walk_recursive($v, function ($x) use (&$out) {
            if (is_numeric(trim((string)$x))) {
                $out[] = (int)trim((string)$x);
            }
        });
        return $out;
    }

    /**
     * Run a search. Returns ordered primary keys (capped at MOCK_SEARCH_LIMIT).
     * Fills $ctx->ignored with params that matched nothing.
     */
    public static function search(Context $ctx, string $entity): array
    {
        $def = Schema::get($entity);
        $fields = $def['fields'];
        $documented = $def['actions']['search'] ?? [];
        $where = ['entity = ?'];
        $bind = [$entity];

        // Office scope.
        if (isset($fields['officeID']) || $entity === 'office') {
            $offices = Auth::readOffices($ctx);
            if (in_array($entity, self::GLOBAL_OFFICE_ENTITIES, true)) {
                $offices[] = -1;
            }
            $col = $entity === 'office' ? 'id' : 'office_id';
            $where[] = $offices ? "$col IN (" . implode(',', array_map('intval', $offices)) . ')' : '0';
        }

        foreach ($ctx->params as $param => $raw) {
            $param = (string)$param;
            if (in_array($param, self::RESERVED, true) || str_starts_with($param, 'include')) {
                continue;
            }
            $target = self::resolve($entity, $param, $fields);
            if ($target === null) {
                if (!in_array($param, $documented, true)) {
                    $ctx->ignored[] = $param;
                }
                continue;
            }
            [$columns, $mode] = $target;
            $cond = self::condition($entity, $param, $columns, $mode, self::decode($raw), $bind);
            if ($cond !== null) {
                $where[] = $cond;
            }
        }

        // Door geo search: a square of searchDistance miles around centerLat/centerLng.
        if (isset($ctx->params['centerLat'], $ctx->params['centerLng']) && isset($fields['lat'])) {
            $miles = (float)($ctx->params['searchDistance'] ?? 50);
            $dLat = $miles / 69.0;
            $dLng = $miles / max(1.0, 69.0 * cos(deg2rad((float)$ctx->params['centerLat'])));
            $where[] = "CAST(json_extract(data,'$.lat') AS REAL) BETWEEN ? AND ? AND CAST(json_extract(data,'$.lng') AS REAL) BETWEEN ? AND ?";
            array_push($bind, (float)$ctx->params['centerLat'] - $dLat, (float)$ctx->params['centerLat'] + $dLat,
                (float)$ctx->params['centerLng'] - $dLng, (float)$ctx->params['centerLng'] + $dLng);
        }

        $sql = 'SELECT id FROM records WHERE ' . implode(' AND ', $where) . ' ORDER BY id LIMIT ' . Config::searchLimit();
        $st = Db::pdo()->prepare($sql);
        // execute([...]) would bind everything as TEXT, and SQLite never equates the
        // INTEGER json_extract() result with TEXT '1' (MySQL would coerce). Bind by type.
        foreach (array_values($bind) as $i => $v) {
            $st->bindValue($i + 1, $v, is_int($v) ? \PDO::PARAM_INT : (is_null($v) ? \PDO::PARAM_NULL : \PDO::PARAM_STR));
        }
        $st->execute();
        return array_map('intval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }

    /**
     * Map a param to [columns[], mode]. mode: eq | start | end.
     * Returns null when the param doesn't correspond to any field.
     */
    private static function resolve(string $entity, string $param, array $fields): ?array
    {
        $def = Schema::get($entity);
        $pk = $def['pk'];
        if (isset(Schema::MULTI_FIELD[$entity][$param])) {
            return [Schema::MULTI_FIELD[$entity][$param], 'eq'];
        }
        if (isset(Schema::ALIASES[$entity][$param])) {
            return [[Schema::ALIASES[$entity][$param]], 'eq'];
        }
        if ($param === $def['idsKey'] || $param === $def['getParam'] || $param === $pk . 's') {
            return [[$pk], 'eq'];
        }
        if (isset($fields[$param])) {
            return [[$param], 'eq'];
        }
        if (str_ends_with($param, 'IDs') && isset($fields[substr($param, 0, -1)])) {
            return [[substr($param, 0, -1)], 'eq'];
        }
        foreach (['Start' => 'start', 'End' => 'end'] as $suffix => $mode) {
            if (str_ends_with($param, $suffix)) {
                $base = substr($param, 0, -strlen($suffix));
                $base = Schema::ALIASES[$entity][$base] ?? $base;
                if (isset($fields[$base])) {
                    return [[$base], $mode];
                }
            }
        }
        return null;
    }

    private static function column(string $entity, string $field): string
    {
        if ($field === Schema::pk($entity)) {
            return 'id';
        }
        return "json_extract(data, '$." . str_replace("'", '', $field) . "')";
    }

    /** Coerce a param value to the stored type so SQLite compares like MySQL would. */
    private static function typed(string $entity, string $field, $v)
    {
        if (is_array($v) || $v === null) {
            return $v;
        }
        $map = Schema::VALUE_MAPS[$entity][$field] ?? null;
        if ($map !== null && isset($map[(string)$v])) {
            return $map[(string)$v];
        }
        $type = Schema::fieldType($entity, $field);
        if (($type === 'int' || $type === 'array' || $field === Schema::pk($entity)) && is_numeric($v)) {
            return (int)$v;
        }
        if ($type === 'decimal' && is_numeric($v)) {
            return (float)$v;
        }
        return is_bool($v) ? (int)$v : (string)$v;
    }

    /** Floats are bound as text, so cast them back to REAL in SQL. */
    private static function ph($v): string
    {
        return is_float($v) ? 'CAST(? AS REAL)' : '?';
    }

    private static function isDateOnly($v): bool
    {
        return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) === 1;
    }

    private static function condition(string $entity, string $param, array $columns, string $mode, $value, array &$bind): ?string
    {
        // Normalize to operator + value.
        if (is_array($value) && array_key_exists('operator', $value)) {
            $op = strtoupper(trim((string)$value['operator']));
            $val = $value['value'] ?? null;
        } elseif (is_array($value)) {
            $op = 'IN';
            $val = $value;
        } elseif (is_string($value) && str_contains($value, ',') && str_ends_with($param, 'IDs')) {
            $op = 'IN';
            $val = explode(',', $value);
        } else {
            $op = '=';
            $val = $value;
        }
        if ($mode === 'start') {
            $op = '>=';
        } elseif ($mode === 'end') {
            $op = '<=';
            if (self::isDateOnly($val)) {
                $val .= ' 23:59:59'; // *End params are inclusive of the whole day
            }
        }
        if (!in_array($op, self::OPERATORS, true)) {
            throw new ApiError("Invalid operator '{$op}' for parameter {$param}.", 400);
        }
        if ($op === '<>') {
            $op = '!=';
        }

        $parts = [];
        foreach ($columns as $field) {
            $col = self::column($entity, $field);
            $type = Schema::fieldType($entity, $field);
            $isString = !in_array($type, ['int', 'decimal', 'array'], true) && $field !== Schema::pk($entity);
            $nocase = $isString ? ' COLLATE NOCASE' : ''; // MySQL's default collation is case-insensitive

            if ($type === 'array') {
                // Membership test on JSON arrays (employee.teamIDs, team.employeeIDs).
                $vals = is_array($val) ? array_values($val) : [$val];
                $in = implode(',', array_fill(0, count($vals), '?'));
                foreach ($vals as $v) {
                    $bind[] = (int)$v;
                }
                $neg = in_array($op, ['!=', 'NOT IN'], true) ? 'NOT ' : '';
                $parts[] = "{$neg}EXISTS (SELECT 1 FROM json_each(data, '$.{$field}') je WHERE je.value IN ($in))";
                continue;
            }

            switch ($op) {
                case 'IN':
                case 'NOT IN':
                    $vals = is_array($val) ? array_values($val) : explode(',', (string)$val);
                    if (!$vals) {
                        $parts[] = $op === 'IN' ? '0' : '1';
                        break;
                    }
                    $phs = [];
                    foreach ($vals as $v) {
                        $bind[] = $t = self::typed($entity, $field, is_string($v) ? trim($v) : $v);
                        $phs[] = self::ph($t);
                    }
                    $parts[] = "$col$nocase $op (" . implode(',', $phs) . ')';
                    break;
                case 'BETWEEN':
                    if (!is_array($val) || count($val) !== 2) {
                        throw new ApiError("BETWEEN requires a value array of two items for parameter {$param}.", 400);
                    }
                    // Like MySQL, a date-only upper bound means midnight: "2025-01-02" excludes
                    // "2025-01-02 08:00:00". Send full datetimes to include the end day.
                    $bind[] = $lo = self::typed($entity, $field, $val[0]);
                    $bind[] = $hi = self::typed($entity, $field, $val[1]);
                    $parts[] = "$col BETWEEN " . self::ph($lo) . ' AND ' . self::ph($hi);
                    break;
                case 'LIKE':
                    $bind[] = (string)$val;
                    $parts[] = "$col LIKE ?";
                    break;
                case 'STARTSWITH':
                    $bind[] = $val . '%';
                    $parts[] = "$col LIKE ?";
                    break;
                case 'ENDSWITH':
                    $bind[] = '%' . $val;
                    $parts[] = "$col LIKE ?";
                    break;
                case 'CONTAINS':
                    $bind[] = '%' . $val . '%';
                    $parts[] = "$col LIKE ?";
                    break;
                default:
                    if ($op === '=' && self::isDateOnly($val) && in_array($type, ['datetime', 'date', 'string'], true)) {
                        // "Filter by the exact date": match the calendar day of a datetime.
                        $bind[] = $val;
                        $parts[] = "substr($col, 1, 10) = ?";
                        break;
                    }
                    $bind[] = $t = self::typed($entity, $field, $val);
                    $parts[] = "$col$nocase $op " . self::ph($t);
            }
        }
        if (!$parts) {
            return null;
        }
        return count($parts) === 1 ? $parts[0] : '(' . implode(' OR ', $parts) . ')';
    }
}
