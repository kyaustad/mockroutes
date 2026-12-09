<?php
declare(strict_types=1);

namespace Mock;

/** An error that becomes a FieldRoutes error envelope. */
final class ApiError extends \RuntimeException
{
    /**
     * @param int  $status      HTTP status when real status codes apply
     * @param bool $alwaysReal  auth (401/403) and rate limits (429) always use the real
     *                          status since 10.6; everything else is HTTP 200 + success:false
     *                          unless the caller sends httpStatusCodes=1.
     */
    public function __construct(string $message, public int $status = 400, public bool $alwaysReal = false)
    {
        parent::__construct($message);
    }
}
