<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminProductRequest extends FormRequest
{
    /**
     * Unit choices offered in the product form.
     *
     * @var list<string>
     */
    public const array UNIT_OPTIONS = ['BOX', 'BOTOL', 'TUBE', 'PCS', 'STRIP', 'SACHET', 'PACK', 'POT'];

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
        $product = $this->route('product');
        $productId = $product instanceof Product ? $product->id : null;

        return [
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'code' => ['nullable', 'string', 'max:20', Rule::unique('products', 'code')->ignore($productId)],
            'unit' => ['required', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:255', Rule::unique('products', 'name')->ignore($productId)],
            'manufacturer_id' => ['required', 'integer', 'exists:manufacturers,id'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'image' => 'foto produk',
            'code' => 'kode obat',
            'unit' => 'satuan',
            'name' => 'nama produk',
            'manufacturer_id' => 'kelompok / pabrik',
            'stock' => 'stok',
        ];
    }

    /**
     * Product attributes from the form, without the uploaded image.
     *
     * @return array{code: ?string, unit: string, name: string, manufacturer_id: int, stock: int}
     */
    public function productAttributes(): array
    {
        return [
            'code' => $this->validated('code'),
            'unit' => mb_strtoupper(trim((string) $this->validated('unit'))),
            'name' => trim((string) $this->validated('name')),
            'manufacturer_id' => (int) $this->validated('manufacturer_id'),
            'stock' => (int) $this->validated('stock'),
        ];
    }
}
