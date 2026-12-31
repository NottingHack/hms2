<?php

namespace HMS\Entities\Phones;

// See https://asteriskrecipes.com/guides/reporting/cdr-variables-and-disposition-values
abstract class CallDispositionType
{
    /*
     * Call rang but was never answered (timeout, caller hung up, no response).
     */
    public const NO_ANSWER = 1;

    /*
     * Call could not be placed (bad number, network error, congestion at the switch level).
     */
    public const FAILED = 2;

    /*
     * Destination returned busy.
     */
    public const BUSY = 4;

    /*
     * Call was answered.
     */
    public const ANSWERED = 8;

    /*
     * All circuits busy or destination unavailable.
     */
    public const CONGESTION = 16;

    /**
     * String representation of types for display.
     */
    public const TYPE_STRINGS = [
        self::NO_ANSWER => 'No Answer',
        self::FAILED => 'Call Failed',
        self::BUSY => 'Busy',
        self::ANSWERED => 'Answered',
        self::CONGESTION => 'Congestion',
    ];

    /**
     * Lookup the type from the string.
     */
    public const STRING_TYPES = [
        'NO ANSWER' => self::NO_ANSWER,
        'FAILED' => self::FAILED,
        'BUSY' => self::BUSY,
        'ANSWERED' => self::ANSWERED,
        'CONGESTION' => self::CONGESTION,
    ];
}
