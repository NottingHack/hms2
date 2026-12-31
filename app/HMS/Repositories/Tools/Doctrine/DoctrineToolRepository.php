<?php

namespace HMS\Repositories\Tools\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\Tools\Tool;
use HMS\Repositories\Tools\ToolRepository;

class DoctrineToolRepository extends EntityRepository implements ToolRepository
{
    /**
     * @return Tool[]
     */
    public function findAll(): array
    {
        return parent::findBy([], ['responsibleTeam' => 'ASC']);
    }

    /**
     * Save Tool to the DB.
     *
     * @param Tool $tool
     */
    public function save(Tool $tool)
    {
        $this->getEntityManager()->persist($tool);
        $this->getEntityManager()->flush();
    }

    /**
     * Remove Tool from the DB.
     *
     * @param Tool $tool
     */
    public function remove(Tool $tool)
    {
        $this->getEntityManager()->remove($tool);
        $this->getEntityManager()->flush();
    }
}
