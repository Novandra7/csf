<?php

namespace App\Http\Requests;

use App\Enums\StockLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminProductIndexRequest extends FormRequest
{
    public const int PER_PAGE = 10;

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
            'q' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'integer', 'exists:manufacturers,id'],
            'status' => ['nullable', Rule::enum(StockLevel::class)],
            'page' => ['nullable', 'integer', 'min:1'],
            'tambah' => ['nullable', 'boolean'],
        ];
    }

    public function searchQuery(): string
    {
        return trim((string) $this->validated('q', ''));
    }

    public function manufacturerId(): ?int
    {
        $manufacturerId = $this->validated('manufacturer');

        return $manufacturerId === null ? null : (int) $manufacturerId;
    }

    public function shouldOpenCreateForm(): bool
    {
        return (bool) $this->validated('tambah', false);
    }

    public function stockLevel(): ?StockLevel
    {
        return StockLevel::tryFrom((string) $this->validated('status', ''));
    }
}
