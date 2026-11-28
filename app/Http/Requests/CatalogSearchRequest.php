<?php

namespace App\Http\Requests;

use App\Data\CatalogSearchFilter;
use App\Enums\DrugClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogSearchRequest extends FormRequest
{
    /**
     * Allowed page size options for search results.
     *
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [6, 8, 12, 16];

    /**
     * Allowed dosage form chips in the search sidebar.
     *
     * @var list<string>
     */
    public const array DOSAGE_FORMS = ['Tablet', 'Sirup', 'Kaplet', 'Drops'];

    /**
     * Allowed category slugs for search filtering.
     *
     * @var array<string, string>
     */
    public const array CATEGORY_OPTIONS = [
        'demam-nyeri' => 'Demam & Nyeri',
        'pencernaan' => 'Pencernaan',
        'alergi' => 'Alergi',
        'vitamin' => 'Vitamin',
    ];

    /**
     * Allowed sort keys and their Indonesian labels.
     *
     * @var array<string, string>
     */
    public const array SORT_OPTIONS = [
        'relevant' => 'Paling relevan',
        'price_asc' => 'Harga terendah',
        'price_desc' => 'Harga tertinggi',
        'name_asc' => 'Nama A-Z',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['string', Rule::in(array_keys(self::CATEGORY_OPTIONS))],
            'drug_classes' => ['sometimes', 'array'],
            'drug_classes.*' => ['string', Rule::in(array_column(DrugClass::cases(), 'value'))],
            'dosage_forms' => ['sometimes', 'array'],
            'dosage_forms.*' => ['string', Rule::in(self::DOSAGE_FORMS)],
            'in_stock' => ['sometimes', 'boolean'],
            'min_price' => ['sometimes', 'integer', 'min:0', 'max:50000'],
            'max_price' => ['sometimes', 'integer', 'min:0', 'max:50000'],
            'sort' => ['sometimes', 'string', Rule::in(array_keys(self::SORT_OPTIONS))],
            'per_page' => ['sometimes', 'integer', Rule::in(self::PER_PAGE_OPTIONS)],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    public function toFilter(): CatalogSearchFilter
    {
        $validated = $this->validated();
        $rawMin = (int) ($validated['min_price'] ?? 0);
        $rawMax = (int) ($validated['max_price'] ?? 50000);

        return new CatalogSearchFilter(
            query: trim((string) ($validated['q'] ?? '')),
            categories: array_values($validated['categories'] ?? []),
            drugClasses: array_values($validated['drug_classes'] ?? []),
            dosageForms: array_values($validated['dosage_forms'] ?? []),
            inStockOnly: (bool) ($validated['in_stock'] ?? false),
            minPrice: min($rawMin, $rawMax),
            maxPrice: max($rawMin, $rawMax),
            sort: (string) ($validated['sort'] ?? 'relevant'),
        );
    }

    public function perPage(): int
    {
        return (int) $this->validated('per_page', self::PER_PAGE_OPTIONS[0]);
    }

    public function page(): int
    {
        return (int) $this->validated('page', 1);
    }
}
