<?php

namespace App\Repositories\Placeholder;

use App\Contracts\ProductRepository;
use App\Data\CatalogSearchFilter;
use App\Data\ProductData;
use App\Enums\DrugClass;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Placeholder repository backed by static in-memory catalog data.
 *
 * Replace this binding in AppServiceProvider with an Eloquent-backed
 * implementation once the database migrations and models are active.
 */
final class PlaceholderProductRepository implements ProductRepository
{
    /**
     * {@inheritDoc}
     */
    public function paginate(int $perPage, int $page = 1): LengthAwarePaginator
    {
        $items = $this->all();

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function search(CatalogSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator
    {
        $items = $this->all()->filter(function (ProductData $product) use ($filter): bool {
            if ($filter->query !== '') {
                $needle = mb_strtolower($filter->query);
                $haystack = mb_strtolower(implode(' ', [
                    $product->name,
                    $product->composition,
                    $product->dosageForm,
                    $product->drugClass->label(),
                ]));

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($filter->categories !== [] && ! in_array($product->categorySlug, $filter->categories, true)) {
                return false;
            }

            if ($filter->drugClasses !== [] && ! in_array($product->drugClass->value, $filter->drugClasses, true)) {
                return false;
            }

            if ($filter->dosageForms !== []) {
                $allowedForms = array_map('mb_strtolower', $filter->dosageForms);
                if (! in_array(mb_strtolower($product->dosageForm), $allowedForms, true)) {
                    return false;
                }
            }

            if ($filter->inStockOnly && ! $product->isInStock()) {
                return false;
            }

            if ($product->price < $filter->minPrice || $product->price > $filter->maxPrice) {
                return false;
            }

            return true;
        });

        $sorted = match ($filter->sort) {
            'price_asc' => $items->sortBy('price')->values(),
            'price_desc' => $items->sortByDesc('price')->values(),
            'name_asc' => $items->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values(),
            default => $items->values(),
        };

        return new LengthAwarePaginator(
            $sorted->forPage($page, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function facetCounts(CatalogSearchFilter $filter): array
    {
        $all = $this->all();

        $categories = [
            'demam-nyeri' => 0,
            'pencernaan' => 0,
            'alergi' => 0,
            'vitamin' => 0,
        ];

        $drugClasses = [
            DrugClass::ObatBebas->value => 0,
            DrugClass::ObatBebasTerbatas->value => 0,
            DrugClass::Suplemen->value => 0,
        ];

        foreach ($all as $product) {
            if (array_key_exists($product->categorySlug, $categories)) {
                $categories[$product->categorySlug]++;
            }

            if (array_key_exists($product->drugClass->value, $drugClasses)) {
                $drugClasses[$product->drugClass->value]++;
            }
        }

        return [
            'categories' => $categories,
            'drug_classes' => $drugClasses,
        ];
    }

    /**
     * @return Collection<int, ProductData>
     */
    private function all(): Collection
    {
        $placeholderImage = asset('images/placeholders/product-paracetamol.png');

        return collect([
            new ProductData(
                name: 'Paracetamol',
                slug: 'paracetamol-500-mg',
                composition: 'Paracetamol 500 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Tablet',
                price: 8500,
                unit: 'strip',
                stock: 42,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Paracetamol Sirup',
                slug: 'paracetamol-sirup-120-mg',
                composition: 'Paracetamol 120 mg/5 ml',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Sirup',
                price: 14000,
                unit: 'botol',
                stock: 18,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
                isSaved: true,
                imageBgClass: 'bg-[#7cc4be]',
            ),
            new ProductData(
                name: 'Paracetamol',
                slug: 'paracetamol-650-mg',
                composition: 'Paracetamol 650 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Tablet',
                price: 11500,
                unit: 'strip',
                stock: 27,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Paracetamol Drops',
                slug: 'paracetamol-drops-100-mg',
                composition: 'Paracetamol 100 mg/ml',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Drops',
                price: 19000,
                unit: 'botol',
                stock: 9,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Paracetamol Anak',
                slug: 'paracetamol-anak-160-mg',
                composition: 'Paracetamol 160 mg/5 ml',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Sirup',
                price: 16500,
                unit: 'botol',
                stock: 35,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Paracetamol Kaplet',
                slug: 'paracetamol-kaplet-500-mg',
                composition: 'Paracetamol 500 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Kaplet',
                price: 9000,
                unit: 'strip',
                stock: 12,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Ibuprofen',
                slug: 'ibuprofen-400-mg',
                composition: 'Ibuprofen 400 mg',
                drugClass: DrugClass::ObatBebasTerbatas,
                dosageForm: 'Tablet',
                price: 12000,
                unit: 'strip',
                stock: 36,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'OBH Combi',
                slug: 'obh-combi-sirup',
                composition: 'Succus Liquiritiae 167 mg, Paracetamol 150 mg',
                drugClass: DrugClass::ObatBebasTerbatas,
                dosageForm: 'Sirup',
                price: 19500,
                unit: 'botol',
                stock: 31,
                imageUrl: $placeholderImage,
                categorySlug: 'demam-nyeri',
            ),
            new ProductData(
                name: 'Promag',
                slug: 'promag-tablet',
                composition: 'Hydrotalcite 200 mg, Mg(OH)2 150 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Tablet',
                price: 10500,
                unit: 'strip',
                stock: 58,
                imageUrl: $placeholderImage,
                categorySlug: 'pencernaan',
            ),
            new ProductData(
                name: 'Antasida Doen',
                slug: 'antasida-doen',
                composition: 'Al(OH)3 200 mg, Mg(OH)2 200 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Tablet',
                price: 6000,
                unit: 'strip',
                stock: 64,
                imageUrl: $placeholderImage,
                categorySlug: 'pencernaan',
            ),
            new ProductData(
                name: 'CTM 4 mg',
                slug: 'ctm-4-mg',
                composition: 'Chlorpheniramine Maleate 4 mg',
                drugClass: DrugClass::ObatBebas,
                dosageForm: 'Tablet',
                price: 5500,
                unit: 'strip',
                stock: 48,
                imageUrl: $placeholderImage,
                categorySlug: 'alergi',
            ),
            new ProductData(
                name: 'Vitamin C 500 mg',
                slug: 'vitamin-c-500-mg',
                composition: 'Ascorbic Acid 500 mg',
                drugClass: DrugClass::Suplemen,
                dosageForm: 'Tablet',
                price: 14000,
                unit: 'strip',
                stock: 75,
                imageUrl: $placeholderImage,
                categorySlug: 'vitamin',
            ),
        ]);
    }
}
