<?php

namespace HMS\Repositories\Phones\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Phones\CallDataRecord;
use HMS\Entities\Phones\CallDispositionType;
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
     * Sum outgoing calls for a number.
     *
     * @param string $number
     *
     * @return int|null
     */
    public function sumOutgoingByNumber(string $number)
    {
        $q = parent::createQueryBuilder('phone_cdr')
            ->select('SUM(phone_cdr.billableSeconds) AS billableSeconds')
            ->where('phone_cdr.source = :number');

        return (int) ($q->setParameter('number', $number)->getQuery()->getSingleScalarResult() ?? 0);
    }

    /**
     * Average answer time for a number.
     *
     * @param string $number
     *
     * @return float|null
     */
    public function averageAnswerTimeByNumber(string $number)
    {
        $q = parent::createQueryBuilder('phone_cdr')
            ->select('AVG(phone_cdr.durationSeconds - phone_cdr.billableSeconds) AS avgAnswerTime')
            ->where('phone_cdr.source = :number')
            ->andWhere('phone_cdr.disposition = :answered');

        $q = $q->setParameter('number', $number)
               ->setParameter('answered', CallDispositionType::ANSWERED)
               ->getQuery();

        return (float) ($q->getSingleScalarResult() ?? 0);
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
