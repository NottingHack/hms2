<?php

namespace HMS\Repositories\Forms;

use HMS\Entities\Forms\Form;

interface FormRepository
{
    /**
     * @param int $perPage
     * @param string $pageName
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateAll(int $perPage = 15, string $pageName = 'page');

    /**
     * Save an instance of Form.
     *
     * @param Form $form
     *
     * @return void
     */
    public function save(Form $form);
}
