<?php

namespace App\Http\Controllers;

use App\Contracts\ProductRepository;
use App\Data\CatalogSearchFilter;
use App\Http\Requests\CatalogSearchRequest;
use Illuminate\Contracts\View\View;

class CatalogSearchController extends Controller
{
    public function __invoke(
        CatalogSearchRequest $request,
        ProductRepository $products,
    ): View {
        $filter = $request->toFilter();
        $perPage = $request->perPage();
        $paginator = $products->search($filter, $perPage, $request->page())->withQueryString();
        $facets = $products->facetCounts($filter);

        return view('catalog.search', [
            'products' => $paginator,
            'filter' => $filter,
            'facets' => $facets,
            'categoryOptions' => CatalogSearchRequest::CATEGORY_OPTIONS,
            'sortOptions' => CatalogSearchRequest::SORT_OPTIONS,
            'perPageOptions' => CatalogSearchRequest::PER_PAGE_OPTIONS,
            'perPage' => $perPage,
            'activeChips' => $this->buildActiveChips($filter, $perPage),
            'clearAllUrl' => $this->buildUrl($filter, $perPage, resetFilters: true),
            'relatedSearches' => [
                'paracetamol 500 mg',
                'paracetamol sirup',
                'parasetamol anak',
            ],
        ]);
    }

    /**
     * Build removable active filter chips with their target URLs.
     *
     * @return list<array{label: string, remove_url: string}>
     */
    private function buildActiveChips(
        CatalogSearchFilter $filter,
        int $perPage,
    ): array {
        $chips = [];

        foreach ($filter->categories as $categorySlug) {
            $label = CatalogSearchRequest::CATEGORY_OPTIONS[$categorySlug] ?? $categorySlug;
            $chips[] = [
                'label' => $label,
                'remove_url' => $this->buildUrl($filter, $perPage, removeCategory: $categorySlug),
            ];
        }

        if ($filter->inStockOnly) {
            $chips[] = [
                'label' => 'Stok tersedia',
                'remove_url' => $this->buildUrl($filter, $perPage, clearInStock: true),
            ];
        }

        return $chips;
    }

    private function buildUrl(
        CatalogSearchFilter $filter,
        int $perPage,
        bool $resetFilters = false,
        ?string $removeCategory = null,
        bool $clearInStock = false,
    ): string {
        $params = [];

        if ($filter->query !== '') {
            $params['q'] = $filter->query;
        }

        if (! $resetFilters) {
            $categories = array_values(array_filter(
                $filter->categories,
                fn (string $item): bool => $item !== $removeCategory,
            ));

            if ($categories !== []) {
                $params['categories'] = $categories;
            }

            if ($filter->inStockOnly && ! $clearInStock) {
                $params['in_stock'] = 1;
            }
        }

        if ($filter->sort !== 'relevant') {
            $params['sort'] = $filter->sort;
        }

        if ($perPage !== CatalogSearchRequest::PER_PAGE_OPTIONS[0]) {
            $params['per_page'] = $perPage;
        }

        return route('catalog.search', $params);
    }
}
