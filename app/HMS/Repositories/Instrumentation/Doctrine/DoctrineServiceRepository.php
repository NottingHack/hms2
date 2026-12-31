<?php

namespace HMS\Repositories\Instrumentation\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Instrumentation\Service;
use HMS\Repositories\Instrumentation\ServiceRepository;

class DoctrineServiceRepository extends EntityRepository implements ServiceRepository
{
    /**
     * Finds all entities in the repository.
     *
     * @return array The entities.
     */
    public function findAll(): array
    {
        return parent::findAll();
    }

    /**
     * save Service to the DB.
     *
     * @param  Service $service
     */
    public function save(Service $service)
    {
        $this->getEntityManager()->persist($service);
        $this->getEntityManager()->flush();
    }
}
