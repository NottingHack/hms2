<?php

namespace HMS\Repositories\Printers;

use HMS\Entities\Printers\Printer;

interface PrinterRepository
{
    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     *
     * @return void
     */
    public function save(Printer $pinter);
}
