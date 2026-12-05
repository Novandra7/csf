<?php

namespace App\Models;

use App\Enums\StockLevel;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\ProductFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['category_id', 'manufacturer_id', 'code', 'name', 'slug', 'unit', 'stock', 'is_non_dot', 'description', 'image_path'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasUniqueSlug;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'is_non_dot' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Manufacturer, $this>
     */
    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockLevel(): StockLevel
    {
        return StockLevel::fromStock($this->stock);
    }

    /**
     * Disk holding product photos: the public disk locally, Cloudflare R2 in production.
     */
    public static function imageDisk(): Filesystem
    {
        return Storage::disk(config('filesystems.product_disk'));
    }

    public function imageUrl(): ?string
    {
        return $this->image_path === null ? null : self::imageDisk()->url($this->image_path);
    }

    /**
     * Limit the query to products at the given stock level.
     *
     * @param  Builder<self>  $query
     */
    public function scopeWhereStockLevel(Builder $query, StockLevel $level): void
    {
        match ($level) {
            StockLevel::Safe => $query->where('stock', '>', StockLevel::LOW_THRESHOLD),
            StockLevel::Low => $query->whereBetween('stock', [1, StockLevel::LOW_THRESHOLD]),
            StockLevel::Empty => $query->where('stock', 0),
        };
    }
}
