<?php

namespace App\Contracts;

use App\Data\CategoryData;
use Illuminate\Support\Collection;

interface CategoryRepository
{
    /**
     * Retrieve featured health categories for the catalog landing page.
     *
     * @return Collection<int, CategoryData>
     */
    public function featured(): Collection;
}
