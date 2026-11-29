<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the catalog page with default pagination', function (): void {
    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee('Katalog Produk')
        ->assertSee('Kategori Produk')
        ->assertSee('Obat Herbal')
        ->assertSee('Stok aman')
        ->assertSee('PT. Cahaya Sintesa Farma')
        ->assertSee('Paracetamol 500 mg')
        ->assertDontSee('Rp8.500')
        ->assertSee('Menampilkan 1-8 dari 12 produk');
});

it('supports changing the number of products per page', function (): void {
    $this->get(route('catalog.index', ['per_page' => 12]))
        ->assertSuccessful()
        ->assertSee('Menampilkan 1-12 dari 12 produk');
});

it('paginates to the second page of products', function (): void {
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
