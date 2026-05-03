<?php

namespace HMS\Repositories\Printers;

use HMS\Entities\User;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;

interface PrinterJobRepository
{
    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     */
    public function save(PrinterJob $pinterJob);

    public function findOneByPrinterAndIppJobId(Printer $printer, int $ippJobId);

    public function paginateAll(int $perPage = 15, string $pageName = 'page');

    public function paginateByUser(User $user, int $perPage = 15, string $pageNname = 'page');
}
