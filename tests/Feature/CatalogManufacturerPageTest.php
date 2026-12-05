<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();

    foreach (['IFARS' => 3, 'ERELA' => 2, 'SANBE' => 1] as $name => $productCount) {
        Product::factory()->count($productCount)->for(Manufacturer::factory()->create(['name' => $name]))->create();
    }
});

it('renders the manufacturers page sorted by product count', function (): void {
    $this->get(route('catalog.manufacturers'))
        ->assertSuccessful()
        ->assertSee('Katalog Berdasarkan Pabrik')
        ->assertSeeInOrder(['IFARS', 'ERELA', 'SANBE'])
        ->assertSee('Menampilkan 1-3 dari 3 pabrik')
        ->assertSee('Tidak menemukan pabrik yang dicari?');
});

it('filters manufacturers by search query and initial letter', function (): void {
    $this->get(route('catalog.manufacturers', ['q' => 'sanbe']))
        ->assertSuccessful()
        ->assertSee('SANBE')
        ->assertDontSee('ERELA');

    $this->get(route('catalog.manufacturers', ['letter' => 'I']))
        ->assertSuccessful()
        ->assertSee('IFARS')
        ->assertDontSee('ERELA');
});

it('sorts manufacturers alphabetically when name_asc is selected', function (): void {
    $this->get(route('catalog.manufacturers', ['sort' => 'name_asc']))
        ->assertSuccessful()
        ->assertSeeInOrder(['ERELA', 'IFARS', 'SANBE']);
});

it('validates invalid letter, sort, and per_page query parameters', function (): void {
    $this->get(route('catalog.manufacturers', ['letter' => 'AB']))
        ->assertSessionHasErrors('letter');

    $this->get(route('catalog.manufacturers', ['sort' => 'invalid_sort']))
        ->assertSessionHasErrors('sort');

    $this->get(route('catalog.manufacturers', ['per_page' => 999]))
        ->assertSessionHasErrors('per_page');
});

it('shows product counts without stock units', function (): void {
    $this->get(route('catalog.manufacturers'))
        ->assertSuccessful()
        ->assertSee('PRODUK')
        ->assertDontSee('UNIT STOK')
        ->assertDontSee('Unit stok');

    $this->get(route('catalog.manufacturers', ['sort' => 'stock_desc']))
        ->assertSessionHasErrors('sort');
});
