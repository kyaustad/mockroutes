<?php
declare(strict_types=1);

/*
 * mockroutes bootstrap: config, timezone, autoload.
 *
 * FieldRoutes stores and returns every datetime in Pacific time
 * (America/Los_Angeles) with no conversion, so the whole mock runs in Pacific.
 */
date_default_timezone_set('America/Los_Angeles');
error_reporting(E_ALL);
ini_set('display_errors', '0');

define('MOCK_ROOT', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'Mock\\')) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 5)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

function env_str(string $name, string $default): string
{
    $v = getenv($name);
    return ($v === false || $v === '') ? $default : $v;
}

function env_int(string $name, int $default): int
{
    $v = getenv($name);
    return ($v === false || $v === '') ? $default : (int)$v;
}

function env_bool(string $name, bool $default): bool
{
    $v = getenv($name);
    if ($v === false || $v === '') {
        return $default;
    }
    return in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true);
}
