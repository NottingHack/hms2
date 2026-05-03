<?php

namespace HMS\Repositories\Printers;

use HMS\Entities\Printers\Printer;

interface PrinterRepository
{
    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     */
    public function save(Printer $pinter);

    /**
     * Remove a Printer from the DB.
     *
     * @param Printer $printer
     */
    public function remove(Printer $printer);

    public function paginateAll(int $perPage = 15, string $pageName = 'page');
}
