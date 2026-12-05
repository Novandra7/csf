<?php

namespace App\Http\Controllers;

use App\Enums\StockLevel;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    private const int TOP_MANUFACTURER_COUNT = 6;

    private const int RESTOCK_LIST_SIZE = 5;

    public function __invoke(): View
    {
        $totalProducts = Product::query()->count();
        $lowStockCount = Product::query()->whereStockLevel(StockLevel::Low)->count();
        $emptyStockCount = Product::query()->whereStockLevel(StockLevel::Empty)->count();
        $lastStockUpdate = Product::query()->max('updated_at');

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'manufacturerCount' => Manufacturer::query()->count(),
            'stockCounts' => [
                StockLevel::Safe->value => $totalProducts - $lowStockCount - $emptyStockCount,
                StockLevel::Low->value => $lowStockCount,
                StockLevel::Empty->value => $emptyStockCount,
            ],
            'topManufacturers' => Manufacturer::query()
                ->withCount('products')
                ->orderByDesc('products_count')
                ->orderBy('name')
                ->limit(self::TOP_MANUFACTURER_COUNT)
                ->get(),
            'restockProducts' => Product::query()
                ->with('manufacturer')
                ->where('stock', '<=', StockLevel::LOW_THRESHOLD)
                ->orderBy('stock')
                ->orderBy('name')
                ->limit(self::RESTOCK_LIST_SIZE)
                ->get(),
            'stockDate' => $lastStockUpdate === null ? null : Carbon::parse($lastStockUpdate)->locale('id'),
        ]);
    }
}
