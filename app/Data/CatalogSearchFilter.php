<?php

namespace App\Data;

final readonly class CatalogSearchFilter
{
    /**
     * @param  list<string>  $categories
     */
    public function __construct(
        public string $query = '',
        public array $categories = [],
        public bool $inStockOnly = false,
        public string $sort = 'relevant',
    ) {}

    public function activeFilterCount(): int
    {
        $count = count($this->categories);

        if ($this->inStockOnly) {
            $count++;
        }

        return $count;
    }
}
