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
        public int $price,
        public string $unit,
        public int $stock,
        public string $imageUrl,
        public string $categorySlug = 'demam-nyeri',
        public bool $isSaved = false,
        public ?string $imageBgClass = null,
    ) {}

    public function formattedPrice(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
