<?php

namespace App\Http\Requests;

use App\Data\ManufacturerSearchFilter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogManufacturerRequest extends FormRequest
{
    public const DEFAULT_PER_PAGE = 12;

    /**
     * @var list<int>
     */
    public const ALLOWED_PER_PAGE = [12, 24, 48];

    /**
     * @var array<string, string>
     */
    public const SORT_OPTIONS = [
        'products_desc' => 'Jumlah produk',
        'stock_desc' => 'Unit stok',
        'name_asc' => 'Nama (A-Z)',
        'name_desc' => 'Nama (Z-A)',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'letter' => ['nullable', 'string', 'size:1', 'alpha'],
            'sort' => ['nullable', 'string', Rule::in(array_keys(self::SORT_OPTIONS))],
            'per_page' => ['nullable', 'integer', Rule::in(self::ALLOWED_PER_PAGE)],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function toFilter(): ManufacturerSearchFilter
    {
        return new ManufacturerSearchFilter(
            query: trim((string) $this->validated('q', '')),
            letter: mb_strtoupper(trim((string) $this->validated('letter', ''))),
            sort: (string) $this->validated('sort', 'products_desc'),
        );
    }

    public function perPage(): int
    {
        return (int) $this->validated('per_page', self::DEFAULT_PER_PAGE);
    }

    public function page(): int
    {
        return (int) $this->validated('page', 1);
    }

    /**
     * @return list<int>
     */
    public function perPageOptions(): array
    {
        return self::ALLOWED_PER_PAGE;
    }

    /**
     * @return array<string, string>
     */
    public function sortOptions(): array
    {
        return self::SORT_OPTIONS;
    }
}
