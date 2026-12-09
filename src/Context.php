<?php
declare(strict_types=1);

namespace Mock;

/** Per-request state shared by the API layer. */
final class Context
{
    public float $start;
    public string $method = 'POST';
    public string $endpoint = '';
    public string $action = '';
    /** merged query + body parameters, as received */
    public array $params = [];
    public array $ignored = [];
    public ?array $key = null;
    public array $usage = [];
    public array $limits = [];

    public function __construct()
    {
        $this->start = microtime(true);
    }

    public function wantsStatusCodes(): bool
    {
        return (string)($this->params['httpStatusCodes'] ?? '0') === '1';
    }

    public function flag(string $name): bool
    {
        $v = $this->params[$name] ?? null;
        return $v !== null && $v !== '' && $v !== '0' && $v !== 0 && $v !== false;
    }
}
