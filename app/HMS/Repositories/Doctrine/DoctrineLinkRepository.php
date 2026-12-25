<?php

namespace HMS\Repositories\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Link;
use HMS\Repositories\LinkRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrineLinkRepository extends EntityRepository implements LinkRepository
{
    use PaginatesFromRequest;

    /**
     * Save Link to the DB.
     *
     * @param Link $link
     */
    public function save(Link $link)
    {
        $this->getEntityManager()->persist($link);
        $this->getEntityManager()->flush();
    }

    /**
     * Remove a Link from the DB.
     *
     * @param Link $link
     */
    public function remove(Link $link)
    {
        $this->getEntityManager()->remove($link);
        $this->getEntityManager()->flush();
    }
}
