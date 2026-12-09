<?php
declare(strict_types=1);

namespace Mock;

final class Http
{
    /**
     * Build the response envelope in FieldRoutes' key order and send it.
     * json_encode() without flags escapes "/" as "\/" exactly like the real API.
     */
    public static function envelope(Context $ctx, bool $success, array $payload = [], ?string $error = null, int $status = 200): void
    {
        $params = $ctx->params;
        unset($params['authenticationToken']);
        $out = [
            'params' => $params ?: new \stdClass(),
            'tokenUsage' => $ctx->usage ?: new \stdClass(),
            'tokenLimits' => $ctx->limits ?: new \stdClass(),
            'requestAction' => $ctx->action,
            'endpoint' => $ctx->endpoint,
            'success' => $success,
            'processingTime' => max(1, (int)round((microtime(true) - $ctx->start) * 1000)) . ' milliseconds',
        ];
        foreach ($payload as $k => $v) {
            $out[$k] = $v;
        }
        if ($error !== null) {
            $out['errorMessage'] = $error;
        }
        if ($ctx->key !== null) {
            $out['requestAPIKeyType'] = $ctx->key['key_type'];
        }
        $out['ignoredParams'] = array_values(array_unique($ctx->ignored));
        self::json($out, $status);
    }

    public static function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
