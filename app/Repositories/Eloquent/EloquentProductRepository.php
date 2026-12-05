<?php

namespace App\Repositories\Eloquent;

use App\Contracts\ProductRepository;
use App\Data\CatalogSearchFilter;
use App\Data\ProductData;
use App\Http\Requests\CatalogSearchRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class EloquentProductRepository implements ProductRepository
{
    /**
     * {@inheritDoc}
     */
    public function paginate(int $perPage, int $page = 1): LengthAwarePaginator
    {
        return $this->toProductData(
            $this->catalogQuery()->orderBy('name')->paginate($perPage, page: $page),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function search(CatalogSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator
    {
        $query = $this->catalogQuery()
            ->when($filter->query !== '', function (Builder $query) use ($filter): void {
                $query->where(function (Builder $query) use ($filter): void {
                    $query->where('name', 'like', "%{$filter->query}%")
                        ->orWhereRelation('manufacturer', 'name', 'like', "%{$filter->query}%");
                });
            })
            ->when($filter->categories !== [], fn (Builder $query) => $query->whereRelation('category', fn (Builder $query) => $query->whereIn('slug', $filter->categories)))
            ->when($filter->inStockOnly, fn (Builder $query) => $query->where('stock', '>', 0));

        match ($filter->sort) {
            'name_desc' => $query->orderByDesc('name'),
            'name_asc' => $query->orderBy('name'),
            // Relevant: names that start with the keyword first.
            default => $query->when($filter->query !== '', fn (Builder $query) => $query->orderByRaw('name like ? desc', ["{$filter->query}%"]))->orderBy('name'),
        };

        return $this->toProductData($query->paginate($perPage, page: $page));
    }

    /**
     * {@inheritDoc}
     */
    public function facetCounts(CatalogSearchFilter $filter): array
    {
        $counts = Category::query()
            ->whereIn('slug', array_keys(CatalogSearchRequest::CATEGORY_OPTIONS))
            ->withCount('products')
            ->pluck('products_count', 'slug')
            ->all();

        return [
            'categories' => [...array_fill_keys(array_keys(CatalogSearchRequest::CATEGORY_OPTIONS), 0), ...$counts],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function findBySlug(string $slug): ?ProductData
    {
        $product = $this->catalogQuery()->where('slug', $slug)->first();

        return $product === null ? null : ProductData::fromModel($product);
    }

    /**
     * @return Builder<Product>
     */
    private function catalogQuery(): Builder
    {
        return Product::query()->with(['manufacturer', 'category']);
    }

    /**
     * @param  LengthAwarePaginator<int, Product>  $paginator
     * @return LengthAwarePaginator<int, ProductData>
     */
    private function toProductData(LengthAwarePaginator $paginator): LengthAwarePaginator
    {
        return $paginator->through(fn (Product $product): ProductData => ProductData::fromModel($product));
    }
}
