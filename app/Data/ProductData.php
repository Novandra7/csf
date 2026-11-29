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
        public string $manufacturer = 'SANBE',
        public ?string $description = null,
    ) {}

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function stockLevel(): string
    {
        if ($this->stock > 25) {
            return 'safe';
        }

        if ($this->stock > 0) {
            return 'low';
        }

        return 'empty';
    }

    public function stockBadgeLabel(): string
    {
        return match ($this->stockLevel()) {
            'safe' => 'Stok aman',
            'low' => 'Stok menipis',
            default => 'Stok habis',
        };
    }

    public function stockCountLabel(): string
    {
        return match ($this->stockLevel()) {
            'safe' => '> 50 produk',
            'low' => '< 25 produk',
            default => '0 produk',
        };
    }

    public function descriptionText(): string
    {
        if ($this->description !== null && trim($this->description) !== '') {
            return $this->description;
        }

        return sprintf(
            '%s merupakan produk farmasi dengan kandungan %s yang digunakan sesuai indikasi dan petunjuk pemakaian. Dikemas dalam bentuk %s yang praktis, produk ini tersedia dalam satuan %s dengan stok yang dapat disesuaikan berdasarkan ketersediaan produk.',
            $this->name,
            $this->composition,
            mb_strtolower($this->dosageForm),
            mb_strtolower($this->unit),
        );
    }
}
