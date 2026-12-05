<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminProductImportRequest;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminProductImportController extends Controller
{
    /**
     * Create products from an uploaded stock report. Existing products (same code,
     * or same name when the row has no code) are left untouched, except that a
     * "non dot" row marks them as non-prescription.
     */
    public function __invoke(AdminProductImportRequest $request): RedirectResponse
    {
        $rows = $request->productRows();

        [$createdCount, $skippedCount] = DB::transaction(function () use ($rows): array {
            $manufacturerIds = Manufacturer::query()->pluck('id', 'name')->all();
            $manufacturerSlugs = array_flip(Manufacturer::query()->pluck('slug')->all());
            $products = Product::query()->get(['id', 'code', 'name', 'slug', 'is_non_dot']);
            $productsByCode = $products->whereNotNull('code')->keyBy('code')->all();
            $productsByName = $products->keyBy(fn (Product $product): string => mb_strtoupper($product->name))->all();
            $productSlugs = array_flip($products->pluck('slug')->all());
            $createdCount = 0;
            $skippedCount = 0;

            foreach ($rows as $row) {
                $nameKey = mb_strtoupper($row['name']);
                $existingProduct = ($row['code'] !== null ? $productsByCode[$row['code']] ?? null : null)
                    ?? $productsByName[$nameKey] ?? null;

                if ($existingProduct !== null) {
                    if ($row['is_non_dot'] && ! $existingProduct->is_non_dot) {
                        $existingProduct->update(['is_non_dot' => true]);
                    }

                    $skippedCount++;

                    continue;
                }

                $manufacturerIds[$row['manufacturer']] ??= Manufacturer::query()->create([
                    'name' => $row['manufacturer'],
                    'slug' => $this->uniqueSlug($row['manufacturer'], $manufacturerSlugs),
                ])->id;

                $product = Product::query()->create([
                    'manufacturer_id' => $manufacturerIds[$row['manufacturer']],
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'slug' => $this->uniqueSlug($row['name'], $productSlugs),
                    'unit' => $row['unit'],
                    'stock' => $row['stock'],
                    'is_non_dot' => $row['is_non_dot'],
                ]);

                if ($product->code !== null) {
                    $productsByCode[$product->code] = $product;
                }

                $productsByName[$nameKey] = $product;
                $createdCount++;
            }

            return [$createdCount, $skippedCount];
        });

        return to_route('admin.products.index')
            ->with('status', "Import selesai: {$createdCount} produk baru, {$skippedCount} produk sudah ada dilewati.");
    }

    /**
     * Slug for the name, suffixed when another record already uses it.
     *
     * @param  array<string, mixed>  $takenSlugs
     */
    private function uniqueSlug(string $name, array &$takenSlugs): string
    {
        $baseSlug = Str::slug($name) ?: 'item';
        $slug = $baseSlug;

        for ($suffix = 2; isset($takenSlugs[$slug]); $suffix++) {
            $slug = "{$baseSlug}-{$suffix}";
        }

        $takenSlugs[$slug] = true;

        return $slug;
    }
}
