<?php

namespace App\Providers;

use App\Contracts\CategoryRepository;
use App\Contracts\ManufacturerRepository;
use App\Contracts\ProductRepository;
use App\Repositories\Eloquent\EloquentManufacturerRepository;
use App\Repositories\Eloquent\EloquentProductRepository;
use App\Repositories\Placeholder\PlaceholderCategoryRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ProductRepository::class => EloquentProductRepository::class,
        CategoryRepository::class => PlaceholderCategoryRepository::class,
        ManufacturerRepository::class => EloquentManufacturerRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
