<?php

namespace App\Data;

use App\Enums\DrugClass;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $composition,
        public DrugClass $drugClass,
        public string $dosageForm,
        public string $unit,
        public int $stock,
        public string $imageUrl,
        public string $categorySlug = 'demam-nyeri',
        public ?string $imageBgClass = null,
    ) {}

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
