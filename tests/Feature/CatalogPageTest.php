<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the catalog page with default pagination', function (): void {
    $this->get(route('catalog.index'))
        ->assertSuccessful()
        ->assertSee('Katalog Produk')
        ->assertSee('Kategori Kesehatan')
        ->assertSee('Rp8.500')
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
