<?php

namespace App\Contracts;

use App\Data\CatalogSearchFilter;
use App\Data\ProductData;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepository
{
    /**
     * Paginate catalog products.
     *
     * @return LengthAwarePaginator<int, ProductData>
     */
    public function paginate(int $perPage, int $page = 1): LengthAwarePaginator;

    /**
     * Search, filter, sort, and paginate catalog products.
     *
     * @return LengthAwarePaginator<int, ProductData>
     */
    public function search(CatalogSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator;

    /**
     * Compute facet counts for categories and drug classes.
     *
     * @return array{categories: array<string, int>, drug_classes: array<string, int>}
     */
    public function facetCounts(CatalogSearchFilter $filter): array;

    /**
     * Find a single catalog product by its unique slug.
     */
    public function findBySlug(string $slug): ?ProductData;
}
