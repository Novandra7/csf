<?php

namespace App\Providers;

use App\Contracts\CategoryRepository;
use App\Contracts\ManufacturerRepository;
use App\Contracts\ProductRepository;
use App\Repositories\Placeholder\PlaceholderCategoryRepository;
use App\Repositories\Placeholder\PlaceholderManufacturerRepository;
use App\Repositories\Placeholder\PlaceholderProductRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ProductRepository::class => PlaceholderProductRepository::class,
        CategoryRepository::class => PlaceholderCategoryRepository::class,
        ManufacturerRepository::class => PlaceholderManufacturerRepository::class,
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
