<?php

namespace HMS\Repositories\Gatekeeper\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Gatekeeper\Building;
use HMS\Repositories\Gatekeeper\BuildingRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrineBuildingRepository extends EntityRepository implements BuildingRepository
{
    use PaginatesFromRequest;

    /**
     * @param int $id
     *
     * @return null|Building
     */
    public function findOneById(int $id)
    {
        return parent::findOneById($id);
    }

    /**
     * Find all buildings.
     *
     * @return Building[]
     */
    public function findAll(): array
    {
        return parent::findAll();
    }

    /**
     * Save Building to the DB.
     *
     * @param Building $building
     */
    public function save(Building $building)
    {
        $this->getEntityManager()->persist($building);
        $this->getEntityManager()->flush();
    }
}
