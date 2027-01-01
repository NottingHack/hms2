<?php

namespace HMS\Entities\Printers;

use Carbon\Carbon;
use HMS\Traits\Entities\Timestampable;
use HMS\Entities\User;

class PrinterJobStatus
{
    /**
     * Initial state after Validate-Job request has been made.
     */
    public const VALIDATED = 0;

    /**
     * State after Create-Job request has been made.
     */
    public const CREATED = 1;

    /**
     * State after Send-Document request has been made.
     */
    public const SENT = 2;

    /**
     * State after Get-Job-Attributes request returns
     * an attribute `job-state` equal to `completed`.
     */
    public const COMPLETE = 3;

    /**
     * A job which was held and later cancelled.
     */
    public const CANCELLED = 99;

    /**
     * At some point we'll give up.
     */
    public const FAILED = 100;

    /**
     * Friendly strings for the type.
     */
    public const TYPE_STRINGS = [
        self::VALIDATED => 'Validated',
        self::CREATED => 'Created',
        self::SENT => 'Sent',
        self::COMPLETE => 'Complete',
        self::CANCELLED => 'Cancelled',
        self::FAILED => 'Failed',
    ];
}
