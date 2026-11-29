<?php

namespace App\Data;

final readonly class ManufacturerSearchFilter
{
    public function __construct(
        public string $query = '',
        public string $letter = '',
        public string $sort = 'products_desc',
    ) {}
}
