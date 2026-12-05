<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the catalog page with default pagination', function (): void {
    Product::factory()->create(['name' => 'ACDAT CR 5G', 'stock' => 67]);
    Product::factory()->count(11)->create();

    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee('Katalog Produk')
        ->assertSee('Kategori Produk')
        ->assertSee('Obat Herbal')
        ->assertSee('Stok tersedia')
        ->assertSee('PT. Cahaya Sintesa Farma')
        ->assertSeeInOrder(['ACDAT CR 5G', 'Pabrik', 'Satuan'])
        ->assertSee('Menampilkan 1-8 dari 12 produk');
});

it('supports changing the number of products per page', function (): void {
    Product::factory()->count(12)->create();

    $this->get(route('catalog.index', ['per_page' => 12]))
        ->assertSuccessful()
        ->assertSee('Menampilkan 1-12 dari 12 produk');
});

it('paginates to the second page of products', function (): void {
    Product::factory()->count(12)->create();

    $this->get(route('catalog.index', ['page' => 2]))
        ->assertSuccessful()
        ->assertSee('Menampilkan 9-12 dari 12 produk');
});

it('validates allowed per_page values', function (): void {
    $this->get(route('catalog.index', ['per_page' => 999]))
        ->assertSessionHasErrors('per_page');
});

it('includes the interactive search modal markup on the catalog page', function (): void {
    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee('PENCARIAN TERAKHIR')
        ->assertSee('PENCARIAN POPULER')
        ->assertSee('TELUSURI KATEGORI')
        ->assertSee('KATA KUNCI TERKAIT')
        ->assertSee('Ketik minimal 2 huruf');
});

it('shows a short page list with gaps when there are many pages', function (): void {
    Product::factory()->count(200)->create();

    $html = $this->get(route('catalog.index', ['page' => 12]))
        ->assertSuccessful()
        ->assertSee('Menampilkan 89-96 dari 200 produk')
        ->getContent();

    preg_match('/<nav aria-label="Navigasi halaman katalog".*?<\/nav>/s', $html, $navigation);

    expect(preg_replace('/\s+/', ' ', trim(strip_tags($navigation[0]))))->toBe('Halaman 12 dari 25 1 2 ... 11 12 13 ... 24 25');
});
