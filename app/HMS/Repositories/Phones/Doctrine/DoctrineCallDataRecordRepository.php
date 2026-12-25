<?php

namespace HMS\Repositories\Phones\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Phones\CallDataRecord;
use HMS\Repositories\Phones\CallDataRecordRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrineCallDataRecordRepository extends EntityRepository implements CallDataRecordRepository
{
    use PaginatesFromRequest;

    /**
     * Paginate all calls.
     *
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|CallDataRecord[]
     */
    public function paginateAll(int $perPage = 100, string $pageName = 'page')
    {
        $q = parent::createQueryBuilder('phone_cdr');
        $q = $q->getQuery();

        return $this->paginate($q, $perPage, $pageName);
    }

    /**
     * Paginate calls by a specific phone number.
     *
     * @param string $number
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|CallDataRecord[]
     */
    public function paginateByNumber(string $number, $perPage = 20, $pageName = 'page')
    {
        $q = parent::createQueryBuilder('phone_cdr')
            ->where('phone_cdr.source = :number')
            ->orWhere('phone_cdr.destination = :number')
            ->orderBy('phone_cdr.startDateTime', 'DESC');

        $q = $q->setParameter('number', $number)->getQuery();

        return $this->paginate($q, $perPage, $pageName);
    }

    /**
     * Save an call data record.
     *
     * @param CallDataRecord $cdr
     */
    public function save(CallDataRecord $cdr)
    {
        $this->getEntityManager()->persist($cdr);
        $this->getEntityManager()->flush();
    }
}
