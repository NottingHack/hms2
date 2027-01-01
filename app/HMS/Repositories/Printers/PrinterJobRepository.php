<?php

namespace HMS\Repositories\Printers;

use HMS\Entities\User;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;

interface PrinterJobRepository
{

    /**
     * Find a PrinterJob for a given Printer and remote job id.
     *
     * @param Printer $printer
     * @param int $ippJobId
     *
     * @return null|PrinterJob
     */
    public function findOneByPrinterAndIppJobId(Printer $printer, int $ippJobId);

    /**
     * Paginate all print jobs from a user.
     *
     * @param User $user
     * @param int $perPage
     * @param string $pageName
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateByUser(User $user, int $perPage = 15, string $pageNname = 'page');

    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     */
    public function save(PrinterJob $pinterJob);

}
