<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminProductIndexRequest;
use App\Http\Requests\AdminProductRequest;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Throwable;

class AdminProductController extends Controller
{
    private const string IMAGE_DIRECTORY = 'products';

    public function index(AdminProductIndexRequest $request): View
    {
        $searchQuery = $request->searchQuery();
        $manufacturerId = $request->manufacturerId();
        $stockLevel = $request->stockLevel();
        $isNonDot = $request->isNonDot();

        $products = Product::query()
            ->with('manufacturer')
            ->when($searchQuery !== '', function ($query) use ($searchQuery): void {
                $query->where(function ($query) use ($searchQuery): void {
                    $query->where('name', 'like', "%{$searchQuery}%")
                        ->orWhere('code', 'like', "%{$searchQuery}%")
                        ->orWhereRelation('manufacturer', 'name', 'like', "%{$searchQuery}%");
                });
            })
            ->when($manufacturerId !== null, fn ($query) => $query->where('manufacturer_id', $manufacturerId))
            ->when($stockLevel !== null, fn ($query) => $query->whereStockLevel($stockLevel))
            ->when($isNonDot !== null, fn ($query) => $query->where('is_non_dot', $isNonDot))
            ->orderBy('name')
            ->paginate(AdminProductIndexRequest::PER_PAGE)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'totalProducts' => Product::query()->count(),
            'manufacturers' => Manufacturer::query()->orderBy('name')->get(['id', 'name']),
            'unitOptions' => collect(AdminProductRequest::UNIT_OPTIONS)
                ->merge(Product::query()->distinct()->pluck('unit'))
                ->unique()
                ->sort()
                ->values(),
            'searchQuery' => $searchQuery,
            'selectedManufacturerId' => $manufacturerId,
            'selectedStockLevel' => $stockLevel,
            'selectedJenis' => $request->validated('jenis'),
            'shouldOpenCreateForm' => $request->shouldOpenCreateForm(),
        ]);
    }

    public function store(AdminProductRequest $request): RedirectResponse
    {
        $attributes = $request->productAttributes();

        $imagePath = $this->storeImage($request->file('image'));

        try {
            Product::query()->create([
                ...$attributes,
                'slug' => Product::uniqueSlug($attributes['name']),
                'image_path' => $imagePath,
            ]);
        } catch (Throwable $exception) {
            $this->deleteImage($imagePath);

            throw $exception;
        }

        return to_route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(AdminProductRequest $request, Product $product): RedirectResponse
    {
        $attributes = $request->productAttributes();
        $previousImagePath = $product->image_path;
        $newImagePath = $this->storeImage($request->file('image'));

        try {
            $product->update([
                ...$attributes,
                'slug' => $attributes['name'] === $product->name ? $product->slug : Product::uniqueSlug($attributes['name'], $product->id),
                'image_path' => $newImagePath ?? $previousImagePath,
            ]);
        } catch (Throwable $exception) {
            $this->deleteImage($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteImage($previousImagePath);
        }

        return back()->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        $this->deleteImage($product->image_path);

        return back()->with('status', 'Produk berhasil dihapus.');
    }

    private function storeImage(?UploadedFile $image): ?string
    {
        if ($image === null) {
            return null;
        }

        return Product::imageDisk()->putFile(self::IMAGE_DIRECTORY, $image) ?: throw new RuntimeException('Foto produk gagal disimpan.');
    }

    private function deleteImage(?string $imagePath): void
    {
        if ($imagePath !== null) {
            Product::imageDisk()->delete($imagePath);
        }
    }
}
