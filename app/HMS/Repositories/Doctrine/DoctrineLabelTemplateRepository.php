<?php

namespace HMS\Repositories\Doctrine;

use Doctrine\ORM\EntityRepository;
use HMS\Entities\LabelTemplate;
use HMS\Repositories\LabelTemplateRepository;
use LaravelDoctrine\ORM\Pagination\PaginatesFromRequest;

class DoctrineLabelTemplateRepository extends EntityRepository implements LabelTemplateRepository
{
    use PaginatesFromRequest;

    /**
     * Find a temple in the DB.
     *
     * @param string $templateName
     *
     * @return LabelTemplate|null
     */
    public function findOneByTemplateName($templateName)
    {
        return parent::findOneByTemplateName($templateName);
    }

    /**
     * Save temple to the DB.
     *
     * @param LabelTemplate $labelTemplate
     */
    public function save(LabelTemplate $labelTemplate)
    {
        $this->getEntityManager()->persist($labelTemplate);
        $this->getEntityManager()->flush();
    }

    /**
     * Remove a temple from the DB.
     *
     * @param LabelTemplate $labelTemplate
     */
    public function remove(LabelTemplate $labelTemplate)
    {
        $this->getEntityManager()->remove($labelTemplate);
        $this->getEntityManager()->flush();
    }
}
