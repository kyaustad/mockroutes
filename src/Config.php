<?php
declare(strict_types=1);

namespace Mock;

/**
 * Runtime knobs. Every value can be set with an environment variable so the
 * same build can reproduce different FieldRoutes behaviors in tests.
 */
final class Config
{
    /** SQLite database file. */
    public static function dbPath(): string
    {
        return env_str('MOCK_DB_PATH', MOCK_ROOT . '/data/mockroutes.sqlite');
    }

    /** Max IDs a search returns. Real API: 50,000. Lower it to exercise pagination/splitting code. */
    public static function searchLimit(): int
    {
        return env_int('MOCK_SEARCH_LIMIT', 50000);
    }

    /** Max records a get / includeData returns. Real API: 1,000, no exceptions (10.6). */
    public static function getLimit(): int
    {
        return env_int('MOCK_GET_LIMIT', 1000);
    }

    /**
     * Docs say every request must be POST, but GET with query-string params is
     * accepted by production (ai-backend synced with GET for its whole life).
     * Set MOCK_REJECT_GET=1 to follow the docs literally.
     */
    public static function rejectGet(): bool
    {
        return env_bool('MOCK_REJECT_GET', false);
    }

    /**
     * Before 10.6 (Oct 12 2026), bad credentials could come back as HTTP 200
     * with success=false. MOCK_LEGACY_AUTH=1 reproduces that.
     */
    public static function legacyAuthErrors(): bool
    {
        return env_bool('MOCK_LEGACY_AUTH', false);
    }

    /** Artificial latency per request, in ms. */
    public static function latencyMs(): int
    {
        return env_int('MOCK_LATENCY_MS', 0);
    }

    /** Percent (0-100) of /api requests that fail with HTTP 500, for retry testing. */
    public static function failRate(): int
    {
        return env_int('MOCK_FAIL_RATE', 0);
    }

    /** Seed used when the database is created automatically. */
    public static function seed(): int
    {
        return env_int('MOCK_SEED', 1337);
    }

    /** Data volume multiplier for automatic seeding. */
    public static function scale(): float
    {
        return (float)env_str('MOCK_SCALE', '1');
    }

    /** Disable the /_mock admin API (e.g. on a shared box). */
    public static function adminEnabled(): bool
    {
        return env_bool('MOCK_ADMIN', true);
    }
}
