<?php

namespace HMS\Repositories\Snackspace;

use HMS\Entities\Snackspace\Product;

interface ProductRepository
{
    /**
     * Find a Product.
     *
     * @param int $id
     *
     * @return null|Product
     */
    public function findOneById(int $id);

    /**
     * Finds all entities in the repository.
     *
     * @return Product[]
     */
    public function findAll();

    /**
     * @param int $perPage
     * @param string $pageName
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateAll(int $perPage = 15, string $pageName = 'page');

    /**
     * @param string $queryString
     * @param int $perPage
     * @param string $pageName
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateQuery($queryString, $perPage = 15, $pageName = 'page');

    /**
     * Save Product to the DB.
     *
     * @param Product $product
     */
    public function save(Product $product);
}
