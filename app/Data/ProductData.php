<?php

namespace App\Data;

use App\Enums\StockLevel;
use App\Models\Product;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $unit,
        public int $stock,
        public string $imageUrl,
        public string $manufacturer,
        public ?string $categorySlug = null,
        public ?string $imageBgClass = null,
        public ?string $description = null,
    ) {}

    /**
     * Build catalog data from a product with its manufacturer and category loaded.
     */
    public static function fromModel(Product $product): self
    {
        return new self(
            name: $product->name,
            slug: $product->slug,
            unit: $product->unit,
            stock: $product->stock,
            imageUrl: $product->imageUrl() ?? asset('images/placeholders/product-akilen.png'),
            manufacturer: $product->manufacturer->name,
            categorySlug: $product->category?->slug,
            description: $product->description,
        );
    }

    public function stockLevel(): string
    {
        return StockLevel::fromStock($this->stock)->value;
    }

    public function stockBadgeLabel(): string
    {
        return StockLevel::fromStock($this->stock)->label();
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
            '%s dari %s tersedia dalam satuan %s. Hubungi kami untuk informasi ketersediaan dan pemesanan.',
            $this->name,
            $this->manufacturer,
            mb_strtolower($this->unit),
        );
    }
}
