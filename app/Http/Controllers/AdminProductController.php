<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminProductIndexRequest;
use App\Http\Requests\AdminProductRequest;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    private const string IMAGE_DIRECTORY = 'products';

    public function index(AdminProductIndexRequest $request): View
    {
        $searchQuery = $request->searchQuery();
        $manufacturerId = $request->manufacturerId();
        $stockLevel = $request->stockLevel();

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
            'shouldOpenCreateForm' => $request->shouldOpenCreateForm(),
        ]);
    }

    public function store(AdminProductRequest $request): RedirectResponse
    {
        $attributes = $request->productAttributes();

        // shortcut: names are unique but two names can still share a slug (e.g. "A+B" and "A B"); add a suffix when that shows up in real data.
        Product::query()->create([
            ...$attributes,
            'slug' => Str::slug($attributes['name']),
            'image_path' => $this->storeImage($request->file('image')),
        ]);

        return to_route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(AdminProductRequest $request, Product $product): RedirectResponse
    {
        $attributes = $request->productAttributes();
        $previousImagePath = $product->image_path;
        $newImagePath = $this->storeImage($request->file('image'));

        $product->update([
            ...$attributes,
            'slug' => Str::slug($attributes['name']),
            'image_path' => $newImagePath ?? $previousImagePath,
        ]);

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
        return $image?->store(self::IMAGE_DIRECTORY, 'public') ?: null;
    }

    private function deleteImage(?string $imagePath): void
    {
        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
