<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminProductImportRequest;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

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
            // Keys are uppercased because MySQL compares names case-insensitively.
            $manufacturerIds = Manufacturer::query()->pluck('id', 'name')->mapWithKeys(fn (int $id, string $name): array => [mb_strtoupper($name) => $id])->all();
            $products = Product::query()->get(['id', 'code', 'name', 'slug', 'is_non_dot']);
            $productsByCode = $products->whereNotNull('code')->keyBy('code')->all();
            $productsByName = $products->keyBy(fn (Product $product): string => mb_strtoupper($product->name))->all();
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

                $manufacturerKey = mb_strtoupper($row['manufacturer']);
                $manufacturerIds[$manufacturerKey] ??= Manufacturer::query()->create([
                    'name' => $row['manufacturer'],
                    'slug' => Manufacturer::uniqueSlug($row['manufacturer']),
                ])->id;

                $product = Product::query()->create([
                    'manufacturer_id' => $manufacturerIds[$manufacturerKey],
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'slug' => Product::uniqueSlug($row['name']),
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
}
