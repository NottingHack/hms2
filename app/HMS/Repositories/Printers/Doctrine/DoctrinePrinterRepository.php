<?php

namespace HMS\Repositories\Printers\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Printers\Printer;
use HMS\Repositories\Printers\PrinterRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrinePrinterRepository extends EntityRepository implements PrinterRepository
{
    use PaginatesFromRequest;

    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     *
     * @return void
     */
    public function save(Printer $printer)
    {
        $this->getEntityManager()->persist($printer);
        $this->getEntityManager()->flush();
    }
}
