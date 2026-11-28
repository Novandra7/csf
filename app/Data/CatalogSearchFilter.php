<?php

namespace App\Data;

final readonly class CatalogSearchFilter
{
    /**
     * @param  list<string>  $categories
     * @param  list<string>  $drugClasses
     * @param  list<string>  $dosageForms
     */
    public function __construct(
        public string $query = '',
        public array $categories = [],
        public array $drugClasses = [],
        public array $dosageForms = [],
        public bool $inStockOnly = false,
        public string $sort = 'relevant',
    ) {}

    public function activeFilterCount(): int
    {
        $count = count($this->categories)
            + count($this->drugClasses)
            + count($this->dosageForms);

        if ($this->inStockOnly) {
            $count++;
        }

        return $count;
    }
}
