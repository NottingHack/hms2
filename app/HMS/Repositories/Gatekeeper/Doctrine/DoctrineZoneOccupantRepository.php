<?php

namespace HMS\Repositories\Gatekeeper\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Gatekeeper\ZoneOccupant;
use HMS\Entities\User;
use HMS\Repositories\Gatekeeper\ZoneOccupantRepository;

class DoctrineZoneOccupantRepository extends EntityRepository implements ZoneOccupantRepository
{
    /**
     * Find One By User.
     *
     * @param User$user
     *
     * @return null|ZoneOccupant
     */
    public function findOneByUser(User $user)
    {
        return parent::findOneByUser($user);
    }

    /**
     * Save ZoneOccupant to the DB.
     *
     * @param ZoneOccupant $zoneOccupant
     */
    public function save(ZoneOccupant $zoneOccupant)
    {
        $this->getEntityManager()->persist($zoneOccupant);
        $this->getEntityManager()->flush();
    }
}
