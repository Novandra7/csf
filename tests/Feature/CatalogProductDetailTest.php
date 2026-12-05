<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the product detail page for a valid product slug', function (): void {
    Product::factory()
        ->for(Manufacturer::factory()->create(['name' => 'SANBE']))
        ->create(['name' => 'PARACETAMOL 500 MG', 'slug' => 'paracetamol-500-mg', 'unit' => 'BOX', 'stock' => 64]);

    $this->get(route('catalog.show', 'paracetamol-500-mg'))
        ->assertSuccessful()
        ->assertSee('Beranda')
        ->assertSee('Semua Katalog')
        ->assertSee('PARACETAMOL 500 MG')
        ->assertSee('Stok tersedia')
        ->assertSee('> 10 produk')
        ->assertSee('Detail Produk')
        ->assertSee('Kelompok')
        ->assertSee('SANBE')
        ->assertSee('Satuan')
        ->assertSee('BOX')
        ->assertSee('Deskripsi Produk')
        ->assertSee('PARACETAMOL 500 MG dari SANBE tersedia dalam satuan box.')
        ->assertSee('PT. Cahaya Sintesa Farma')
        ->assertSee(asset('images/placeholders/product.svg'), false)
        ->assertDontSee('Pencarian populer:');
});

it('renders the appropriate stock badge for low stock and out of stock products on the detail page', function (): void {
    Product::factory()->lowStock()->create(['slug' => 'paracetamol-650-mg']);
    Product::factory()->outOfStock()->create(['slug' => 'paracetamol-drops-100-mg']);

    $this->get(route('catalog.show', 'paracetamol-650-mg'))
        ->assertSuccessful()
        ->assertSee('Stok menipis')
        ->assertSee('≤ 10 produk');

    $this->get(route('catalog.show', 'paracetamol-drops-100-mg'))
        ->assertSuccessful()
        ->assertSee('Stok habis')
        ->assertSee('0 produk');
});

it('returns 404 when the product slug does not exist', function (): void {
    $this->get(route('catalog.show', 'produk-tidak-ditemukan'))
        ->assertNotFound();
});

it('links product cards on the catalog page to their detail page', function (): void {
    Product::factory()->create(['slug' => 'paracetamol-500-mg']);

    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee(route('catalog.show', 'paracetamol-500-mg'), false);
});
