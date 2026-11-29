<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the product detail page for a valid product slug', function (): void {
    $this->get(route('catalog.show', 'paracetamol-500-mg'))
        ->assertSuccessful()
        ->assertSee('Beranda')
        ->assertSee('Semua Katalog')
        ->assertSee('Paracetamol')
        ->assertSee('Stok aman')
        ->assertSee('> 50 produk')
        ->assertSee('Detail Produk')
        ->assertSee('Kelompok')
        ->assertSee('SANBE')
        ->assertSee('Satuan')
        ->assertSee('BOX')
        ->assertSee('Deskripsi Produk')
        ->assertSee('Paracetamol merupakan produk farmasi dengan kandungan Paracetamol 500 mg')
        ->assertSee('PT. Cahaya Sintesa Farma')
        ->assertDontSee('Pencarian populer:');
});

it('renders the appropriate stock badge for low stock and out of stock products on the detail page', function (): void {
    $this->get(route('catalog.show', 'paracetamol-650-mg'))
        ->assertSuccessful()
        ->assertSee('Stok menipis')
        ->assertSee('< 25 produk')
        ->assertSee('IFARS');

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
    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee(route('catalog.show', 'paracetamol-500-mg'), false);
});
