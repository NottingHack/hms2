<?php

namespace HMS\Repositories\Tools\Doctrine;

use Carbon\Carbon;
use Doctrine\ORM\EntityRepository;
use HMS\Entities\Tools\MaintenanceLogEntry;
use HMS\Entities\Tools\Tool;
use HMS\Entities\User;
use HMS\Repositories\Tools\MaintenanceLogEntryRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrineMaintenanceLogEntryRepository extends EntityRepository implements MaintenanceLogEntryRepository
{
    use PaginatesFromRequest;

    /**
     * Find all maintenance for a tool.
     *
     * @param Tool $tool
     *
     * @return MaintenanceLogEntry[]
     */
    public function findByTool(Tool $tool)
    {
        $q = parent::createQueryBuilder('tool_maintenance');

        $q = $q->where('tool_maintenance.tool = :tool_id')
            ->orderBy('tool_maintenance.date', 'DESC');

        $q = $q->setParameter('tool_id', $tool->getId())
            ->getQuery();

        return $q->getResult();
    }

    /**
     * Paginates all forms.
     *
     * @param Tool $tool
     * @param int $perPage = 15
     * @param string $pageName = 'page'
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateForTool(Tool $tool, $perPage = 15, $pageName = 'page')
    {
        $queryBuilder = $this->createQueryBuilder('tool_maintenance');

        $queryBuilder->where('tool_maintenance.tool = :tool_id');
        $queryBuilder->setParameter('tool_id', $tool->getId());

        $queryBuilder->orderBy('tool_maintenance.date', 'DESC');
        $query = $queryBuilder->getQuery();

        return $this->paginate($query, $perPage, $pageName);
    }

    /**
     * Save maintenance log entry to the DB.
     *
     * @param MaintenanceLogEntry $maintenanceLogEntry
     */
    public function save(MaintenanceLogEntry $maintenanceLogEntry)
    {
        $this->getEntityManager()->persist($maintenanceLogEntry);
        $this->getEntityManager()->flush();
    }
}
