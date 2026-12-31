<?php

namespace HMS\Repositories\Phones;

use HMS\Entities\Phones\PhoneExtension;
use HMS\Entities\User;

interface PhoneExtensionRepository
{
    /**
     * Paginate all extensions.
     *
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|PhoneExtension[]
     */
    public function paginateAll(int $perPage = 100, string $pageName = 'page');

    /**
     * Paginate extensions of a specific user.
     *
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|PhoneExtension[]
     */
    public function paginateByUser(User $user, $perPage = 10, $pageName = 'page');

    /**
     * Paginate extensions for a specific category.
     *
     * @param string $category
     * @param int $perPage
     * @param string $pageName
     *
     * @return null|PhoneExtension[]
     */
    public function paginateByCategory($category, $perPage = 10, $pageName = 'page');

    /**
     * Save an extension.
     *
     * @param PhoneExtension $extension
     */
    public function save(PhoneExtension $extension);

    /**
     * Delete an extension.
     *
     * @param PhoneExtension $extension
     */
    public function delete(PhoneExtension $extension);
}
