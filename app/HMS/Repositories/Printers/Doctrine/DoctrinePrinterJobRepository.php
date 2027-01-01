<?php

namespace HMS\Repositories\Printers\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;
use HMS\Entities\User;
use HMS\Repositories\Printers\PrinterJobRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrinePrinterJobRepository extends EntityRepository implements PrinterJobRepository
{
    use PaginatesFromRequest;

    /**
     * Find a PrinterJob for a given Printer and remote job id.
     *
     * @param Printer $printer
     * @param int $ippJobId
     *
     * @return null|PrinterJob
     */
    public function findOneByPrinterAndIppJobId(Printer $printer, int $ippJobId): ?PrinterJob
    {
        return $this->findOneBy([
            'printer' => $printer->getPrinterId(),
            'ippJobId' => $ippJobId,
        ]);
    }

    /**
     * Paginate all print jobs from a user.
     *
     * @param User $user
     * @param int $perPage
     * @param string $pageName
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateByUser(User $user, $perPage = 15, $pageName = 'page')
    {
        $q = parent::createQueryBuilder('printer_jobs')
            ->where('printer_jobs.user = :user_id');

        $q->orderBy('printer_jobs.createdAt', 'DESC');
        $q = $q->setParameter('user_id', $user->getId())->getQuery();

        return $this->paginate($q, $perPage, $pageName);
    }

    /**
     * Save Printer to the DB.
     *
     * @param Printer $printer
     *
     * @return void
     */
    public function save(PrinterJob $printerJob)
    {
        $this->getEntityManager()->persist($printerJob);
        $this->getEntityManager()->flush();
    }

}
