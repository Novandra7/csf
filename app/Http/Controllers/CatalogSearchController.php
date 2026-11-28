<?php

namespace App\Http\Controllers;

use App\Contracts\ProductRepository;
use App\Data\CatalogSearchFilter;
use App\Enums\DrugClass;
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

        $drugClassOptions = [
            DrugClass::ObatBebas->value => 'Obat bebas',
            DrugClass::ObatBebasTerbatas->value => 'Obat bebas terbatas',
            DrugClass::Suplemen->value => 'Suplemen',
        ];

        return view('catalog.search', [
            'products' => $paginator,
            'filter' => $filter,
            'facets' => $facets,
            'categoryOptions' => CatalogSearchRequest::CATEGORY_OPTIONS,
            'drugClassOptions' => $drugClassOptions,
            'dosageForms' => CatalogSearchRequest::DOSAGE_FORMS,
            'sortOptions' => CatalogSearchRequest::SORT_OPTIONS,
            'perPageOptions' => CatalogSearchRequest::PER_PAGE_OPTIONS,
            'perPage' => $perPage,
            'activeChips' => $this->buildActiveChips($filter, $drugClassOptions, $perPage),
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
     * @param  array<string, string>  $drugClassOptions
     * @return list<array{label: string, remove_url: string}>
     */
    private function buildActiveChips(
        CatalogSearchFilter $filter,
        array $drugClassOptions,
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

        foreach ($filter->drugClasses as $drugClassValue) {
            $label = $drugClassOptions[$drugClassValue] ?? (DrugClass::tryFrom($drugClassValue)?->label() ?? $drugClassValue);
            $chips[] = [
                'label' => $label,
                'remove_url' => $this->buildUrl($filter, $perPage, removeDrugClass: $drugClassValue),
            ];
        }

        foreach ($filter->dosageForms as $dosageForm) {
            $chips[] = [
                'label' => $dosageForm,
                'remove_url' => $this->buildUrl($filter, $perPage, removeDosageForm: $dosageForm),
            ];
        }

        if ($filter->inStockOnly) {
            $chips[] = [
                'label' => 'Stok tersedia',
                'remove_url' => $this->buildUrl($filter, $perPage, clearInStock: true),
            ];
        }

        if ($filter->minPrice > 0 || $filter->maxPrice < 50000) {
            $chips[] = [
                'label' => 'Rp'.number_format($filter->minPrice, 0, ',', '.').' - Rp'.number_format($filter->maxPrice, 0, ',', '.'),
                'remove_url' => $this->buildUrl($filter, $perPage, clearPriceRange: true),
            ];
        }

        return $chips;
    }

    private function buildUrl(
        CatalogSearchFilter $filter,
        int $perPage,
        bool $resetFilters = false,
        ?string $removeCategory = null,
        ?string $removeDrugClass = null,
        ?string $removeDosageForm = null,
        bool $clearInStock = false,
        bool $clearPriceRange = false,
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

            $drugClasses = array_values(array_filter(
                $filter->drugClasses,
                fn (string $item): bool => $item !== $removeDrugClass,
            ));

            if ($drugClasses !== []) {
                $params['drug_classes'] = $drugClasses;
            }

            $dosageForms = array_values(array_filter(
                $filter->dosageForms,
                fn (string $item): bool => $item !== $removeDosageForm,
            ));

            if ($dosageForms !== []) {
                $params['dosage_forms'] = $dosageForms;
            }

            if ($filter->inStockOnly && ! $clearInStock) {
                $params['in_stock'] = 1;
            }

            if (! $clearPriceRange) {
                if ($filter->minPrice > 0) {
                    $params['min_price'] = $filter->minPrice;
                }

                if ($filter->maxPrice < 50000) {
                    $params['max_price'] = $filter->maxPrice;
                }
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
