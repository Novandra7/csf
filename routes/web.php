<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminProductExportController;
use App\Http\Controllers\AdminProductImportController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CatalogManufacturerController;
use App\Http\Controllers\CatalogProductController;
use App\Http\Controllers\CatalogSearchController;
use App\Http\Controllers\CatalogSuggestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogController::class)->name('catalog.index');
Route::get('/pabrik', CatalogManufacturerController::class)->name('catalog.manufacturers');
Route::get('/pencarian', CatalogSearchController::class)->name('catalog.search');
Route::get('/pencarian/saran', CatalogSuggestionController::class)->name('catalog.suggestions');
Route::get('/produk/{slug}', CatalogProductController::class)->name('catalog.show');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('produk/export', AdminProductExportController::class)->name('products.export');
    Route::post('produk/import', AdminProductImportController::class)->name('products.import');
    Route::resource('produk', AdminProductController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['produk' => 'product'])
        ->names('products');
});
