<?php

namespace HMS\Repositories\Phones;

use HMS\Entities\Phones\CallDataRecord;

interface CallDataRecordRepository
{
    /**
     * Paginate all phone calls.
     *
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|CallDataRecord[]
     */
    public function paginateAll(int $perPage = 100, string $pageName = 'page');

    /**
     * Paginate calls by a specific phone number.
     *
     * @param string $number
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|CallDataRecord[]
     */
    public function paginateByNumber(string $number, $perPage = 20, $pageName = 'page');

    /**
     * Sum outgoing calls for a number.
     *
     * @param string $number
     *
     * @return int|null
     */
    public function sumOutgoingByNumber(string $number);

    /**
     * Average answer time for a number.
     *
     * @param string $number
     *
     * @return float|null
     */
    public function averageAnswerTimeByNumber(string $number);

    /**
     * Save a record.
     *
     * @param CallDataRecord $cdr
     */
    public function save(CallDataRecord $cdr);
}
