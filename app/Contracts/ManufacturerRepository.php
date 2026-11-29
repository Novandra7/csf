<?php

namespace App\Contracts;

use App\Data\ManufacturerData;
use App\Data\ManufacturerSearchFilter;
use Illuminate\Pagination\LengthAwarePaginator;

interface ManufacturerRepository
{
    /**
     * Search, filter, sort, and paginate catalog manufacturers.
     *
     * @return LengthAwarePaginator<int, ManufacturerData>
     */
    public function search(ManufacturerSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator;

    /**
     * Available alphabet filter pills.
     *
     * @return list<string>
     */
    public function availableLetters(): array;

    /**
     * Aggregate manufacturer and product counts.
     *
     * @return array{manufacturers: int, products: int}
     */
    public function summaryTotals(): array;
}
