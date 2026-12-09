<?php
declare(strict_types=1);

/*
 * mockroutes front controller.
 *
 *   php -S 127.0.0.1:8080 public/index.php      (see bin/serve.ps1 / bin/serve.sh)
 *
 * Routes:
 *   /api/{endpoint}/{action}    FieldRoutes API (search, get, create, update, ...)
 *   /api/{endpoint}/{id}        single record ("[id]" action in the docs)
 *   /_mock/...                  admin/test-control API
 */
require dirname(__DIR__) . '/src/bootstrap.php';

use Mock\{Admin, Api, Config, Context, Http, Query};

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$parts = array_values(array_filter(explode('/', $path), 'strlen'));

// ---- request body: JSON, form-urlencoded or XML; all responses are JSON ----
$rawBody = file_get_contents('php://input') ?: '';
$ctype = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
$body = [];
if ($rawBody !== '') {
    if (str_contains($ctype, 'json') || in_array(ltrim($rawBody)[0] ?? '', ['{', '['], true)) {
        $body = json_decode($rawBody, true);
        if (!is_array($body)) {
            $body = [];
        }
    } elseif (str_contains($ctype, 'xml')) {
        $xml = @simplexml_load_string($rawBody);
        $body = $xml ? json_decode(json_encode($xml), true) : [];
    } elseif (!empty($_POST)) {
        $body = $_POST;
    } else {
        parse_str($rawBody, $body);
    }
}

if (($parts[0] ?? '') === '_mock') {
    Admin::handle($method, array_slice($parts, 1), $body);
    return;
}

if ($path === '/' || $path === '') {
    Http::json([
        'service' => 'mockroutes — FieldRoutes API mock',
        'api' => '/api/{endpoint}/{action}',
        'admin' => '/_mock',
        'docs' => 'README.md',
    ]);
    return;
}

if (Config::latencyMs() > 0) {
    usleep(Config::latencyMs() * 1000);
}

$ctx = new Context();
$ctx->method = $method;
// No version segment exists: /api/v1/customer/search is a 404 on the real API too.
if (($parts[0] ?? '') !== 'api' || count($parts) !== 3) {
    $ctx->endpoint = $parts[1] ?? '';
    $ctx->action = $parts[2] ?? '';
    Http::envelope($ctx, false, [], 'INVALID REQUEST!! badEndpoint', 404);
    return;
}
$ctx->endpoint = $parts[1];
$action = $parts[2];
// Query string and body are merged (PHP $_REQUEST style); body wins.
$ctx->params = array_merge($_GET, $body);
if (ctype_digit($action)) {
    $ctx->params = ['id' => (int)$action] + $ctx->params;
    $action = '[id]';
}
$ctx->action = $action;

$headers = function_exists('getallheaders') ? (getallheaders() ?: []) : [];
foreach ($_SERVER as $k => $v) { // fallback for SAPIs without getallheaders()
    if (str_starts_with($k, 'HTTP_')) {
        $headers[str_replace('_', '', substr($k, 5))] = $v;
    }
}

Api::handle($ctx, $headers);
