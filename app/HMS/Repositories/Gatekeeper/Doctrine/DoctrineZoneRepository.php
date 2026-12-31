<?php

namespace HMS\Repositories\Gatekeeper\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Gatekeeper\Zone;
use HMS\Repositories\Gatekeeper\ZoneRepository;

class DoctrineZoneRepository extends EntityRepository implements ZoneRepository
{
    /**
     * Find all zones.
     *
     * @return Zone[]
     */
    public function findAll(): array
    {
        return parent::findAll();
    }

    /**
     * Find one zone by short name.
     *
     * @param string $shortName
     *
     * @return Zone
     */
    public function findOneByShortName(string $shortName)
    {
        return parent::findOneByShortName($shortName);
    }

    /**
     * Save Zone to the DB.
     *
     * @param Zone $zone
     */
    public function save(Zone $zone)
    {
        $this->getEntityManager()->persist($zone);
        $this->getEntityManager()->flush();
    }
}
