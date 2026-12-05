<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

it('summarises stock levels and lists the products that need restocking', function (): void {
    $manufacturer = Manufacturer::factory()->create(['name' => 'IFARS']);
    Product::factory()->count(3)->for($manufacturer)->create();
    Product::factory()->for($manufacturer)->lowStock()->create(['name' => 'GARABIOTIC 15 G', 'stock' => 1]);
    Product::factory()->for($manufacturer)->outOfStock()->create(['name' => 'VERTILON']);

    $this->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertViewHas('totalProducts', 5)
        ->assertViewHas('stockCounts', ['safe' => 3, 'low' => 1, 'empty' => 1])
        ->assertSeeInOrder(['Perlu Restok', 'VERTILON', 'GARABIOTIC 15 G'])
        ->assertSee('Perlu segera direstok');
});

it('renders an empty catalogue without errors', function (): void {
    $this->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertSee('Semua produk masih ada stok')
        ->assertSee('Belum ada data kelompok.');
});
