<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CatalogSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogController::class)->name('catalog.index');
Route::get('/pencarian', CatalogSearchController::class)->name('catalog.search');
