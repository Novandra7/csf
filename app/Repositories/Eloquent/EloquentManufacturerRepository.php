<?php

namespace App\Repositories\Eloquent;

use App\Contracts\ManufacturerRepository;
use App\Data\ManufacturerData;
use App\Data\ManufacturerSearchFilter;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class EloquentManufacturerRepository implements ManufacturerRepository
{
    /**
     * {@inheritDoc}
     */
    public function search(ManufacturerSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator
    {
        $query = Manufacturer::query()
            ->withCount('products')
            ->withSum('products', 'stock')
            ->when($filter->query !== '', function (Builder $query) use ($filter): void {
                $query->where(function (Builder $query) use ($filter): void {
                    $query->where('name', 'like', "%{$filter->query}%")
                        ->orWhere('initials', 'like', "%{$filter->query}%");
                });
            })
            ->when($filter->letter !== '', fn (Builder $query) => $query->where('name', 'like', mb_strtoupper($filter->letter).'%'));

        match ($filter->sort) {
            'stock_desc' => $query->orderByDesc('products_sum_stock'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderByDesc('products_count'),
        };

        return $query->orderBy('name')
            ->paginate($perPage, page: $page)
            ->through(fn (Manufacturer $manufacturer): ManufacturerData => new ManufacturerData(
                name: $manufacturer->name,
                slug: $manufacturer->slug,
                initials: $manufacturer->initials ?? mb_strtoupper(mb_substr($manufacturer->name, 0, 2)),
                productCount: $manufacturer->products_count,
                stockUnits: (int) $manufacturer->products_sum_stock,
                tone: $manufacturer->id % 2 === 0 ? 'amber' : 'coral',
            ));
    }

    /**
     * {@inheritDoc}
     */
    public function availableLetters(): array
    {
        return Manufacturer::query()
            ->pluck('name')
            ->map(fn (string $name): string => mb_strtoupper(mb_substr(trim($name), 0, 1)))
            ->filter(fn (string $letter): bool => preg_match('/^[A-Z]$/', $letter) === 1)
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * {@inheritDoc}
     */
    public function summaryTotals(): array
    {
        return [
            'manufacturers' => Manufacturer::query()->count(),
            'products' => Product::query()->count(),
        ];
    }
}
