<?php

namespace App\Data;

use App\Enums\StockLevel;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $composition,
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
        return StockLevel::fromStock($this->stock)->value;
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
            'safe' => '> '.StockLevel::LOW_THRESHOLD.' produk',
            'low' => '≤ '.StockLevel::LOW_THRESHOLD.' produk',
            default => '0 produk',
        };
    }

    public function descriptionText(): string
    {
        if ($this->description !== null && trim($this->description) !== '') {
            return $this->description;
        }

        return sprintf(
            '%s merupakan produk farmasi dengan kandungan %s yang digunakan sesuai indikasi dan petunjuk pemakaian. Produk ini tersedia dalam satuan %s dengan stok yang dapat disesuaikan berdasarkan ketersediaan produk.',
            $this->name,
            $this->composition,
            mb_strtolower($this->unit),
        );
    }
}
