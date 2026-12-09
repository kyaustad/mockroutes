<?php
declare(strict_types=1);

namespace Mock;

use PDO;

/**
 * SQLite storage.
 *
 * Every FieldRoutes entity lives in one generic table: records(entity, id, office_id, data).
 * `data` is the record as JSON, keyed by the documented FieldRoutes field names, so
 * search filters run as json_extract() comparisons. Values keep native JSON types in
 * storage (ints compare as ints); the API layer stringifies them on the way out,
 * the way FieldRoutes' PHP/MySQL backend does.
 */
final class Db
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $path = Config::dbPath();
            $isNew = !is_file($path) || filesize($path) === 0;
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0777, true);
            }
            $pdo = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA synchronous = NORMAL');
            $pdo->exec('PRAGMA busy_timeout = 60000');
            self::$pdo = $pdo;
            self::migrate();
            if ($isNew || (int)$pdo->query('SELECT COUNT(*) FROM api_keys')->fetchColumn() === 0) {
                Seeder::run(Config::seed(), Config::scale(), true);
            }
        }
        return self::$pdo;
    }

    public static function migrate(): void
    {
        $pdo = self::$pdo;
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS records (
                entity     TEXT    NOT NULL,
                id         INTEGER NOT NULL,
                office_id  INTEGER NOT NULL DEFAULT 0,
                data       TEXT    NOT NULL,
                PRIMARY KEY (entity, id)
            );
            CREATE INDEX IF NOT EXISTS records_office ON records(entity, office_id);

            CREATE TABLE IF NOT EXISTS api_keys (
                auth_key        TEXT PRIMARY KEY,
                auth_token      TEXT NOT NULL,
                name            TEXT NOT NULL DEFAULT '',
                key_type        TEXT NOT NULL DEFAULT 'standard',  -- standard | global
                office_ids      TEXT NOT NULL DEFAULT '[]',         -- JSON; [] = every office
                fallback_office INTEGER NOT NULL DEFAULT 1,
                read_only       INTEGER NOT NULL DEFAULT 0,
                endpoints       TEXT,                              -- JSON list, NULL = all
                expires_at      TEXT,                              -- Pacific datetime, NULL = never
                key_group       TEXT,                              -- grouped keys share limits
                limit_read_minute  INTEGER NOT NULL DEFAULT 60,
                limit_read_day     INTEGER NOT NULL DEFAULT 3000,
                limit_write_minute INTEGER NOT NULL DEFAULT 60,
                limit_write_day    INTEGER NOT NULL DEFAULT 3000
            );

            CREATE TABLE IF NOT EXISTS request_log (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                ts          REAL    NOT NULL,       -- unix time
                day         TEXT    NOT NULL,       -- Pacific date, for daily limits
                limit_key   TEXT,                   -- auth_key or key_group
                kind        TEXT,                   -- read | write | none
                method      TEXT,
                endpoint    TEXT,
                action      TEXT,
                status      INTEGER,
                success     INTEGER,
                params      TEXT,
                error       TEXT
            );
            CREATE INDEX IF NOT EXISTS request_log_limit ON request_log(limit_key, kind, ts);

            CREATE TABLE IF NOT EXISTS meta (k TEXT PRIMARY KEY, v TEXT);
        SQL);
    }

    // ---- record helpers -------------------------------------------------

    public static function find(string $entity, int $id): ?array
    {
        $st = self::pdo()->prepare('SELECT data FROM records WHERE entity = ? AND id = ?');
        $st->execute([$entity, $id]);
        $row = $st->fetchColumn();
        return $row === false ? null : json_decode($row, true);
    }

    /** @return array<int, array> keyed by id, ordered by id */
    public static function findMany(string $entity, array $ids): array
    {
        $out = [];
        foreach (array_chunk(array_values(array_unique(array_map('intval', $ids))), 500) as $chunk) {
            $in = implode(',', array_fill(0, count($chunk), '?'));
            $st = self::pdo()->prepare("SELECT id, data FROM records WHERE entity = ? AND id IN ($in) ORDER BY id");
            $st->execute([$entity, ...$chunk]);
            foreach ($st as $row) {
                $out[(int)$row['id']] = json_decode($row['data'], true);
            }
        }
        ksort($out);
        return $out;
    }

    public static function save(string $entity, int $id, array $data): void
    {
        $office = (int)($data['officeID'] ?? 0);
        $st = self::pdo()->prepare(
            'INSERT INTO records(entity, id, office_id, data) VALUES (?,?,?,?)
             ON CONFLICT(entity, id) DO UPDATE SET office_id = excluded.office_id, data = excluded.data'
        );
        $st->execute([$entity, $id, $office, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]);
    }

    public static function delete(string $entity, int $id): bool
    {
        $st = self::pdo()->prepare('DELETE FROM records WHERE entity = ? AND id = ?');
        $st->execute([$entity, $id]);
        return $st->rowCount() > 0;
    }

    public static function nextId(string $entity, int $floor = 1): int
    {
        $st = self::pdo()->prepare('SELECT MAX(id) FROM records WHERE entity = ?');
        $st->execute([$entity]);
        return max($floor, (int)$st->fetchColumn() + 1);
    }

    /** Rows of an entity matching a json field value (small helper for relations). */
    public static function where(string $entity, string $field, $value): array
    {
        $st = self::pdo()->prepare("SELECT data FROM records WHERE entity = ? AND json_extract(data, ?) = ? ORDER BY id");
        $st->bindValue(1, $entity);
        $st->bindValue(2, '$.' . $field);
        // json_extract() keeps JSON types: an int field never equals a text-bound '123'.
        $st->bindValue(3, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        $st->execute();
        return array_map(fn($r) => json_decode($r['data'], true), $st->fetchAll());
    }

    public static function meta(string $k, ?string $v = null): ?string
    {
        if ($v !== null) {
            self::pdo()->prepare('INSERT OR REPLACE INTO meta(k, v) VALUES (?, ?)')->execute([$k, $v]);
            return $v;
        }
        $st = self::pdo()->prepare('SELECT v FROM meta WHERE k = ?');
        $st->execute([$k]);
        $r = $st->fetchColumn();
        return $r === false ? null : $r;
    }
}
