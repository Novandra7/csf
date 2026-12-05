<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the search results page for a keyword query', function (): void {
    Product::factory()->create(['name' => 'PARACETAMOL SIRUP']);
    Product::factory()->create(['name' => 'PROMAG']);

    $this->get(route('catalog.search', ['q' => 'paracetamol']))
        ->assertSuccessful()
        ->assertSee('Hasil pencarian untuk')
        ->assertSee('PARACETAMOL SIRUP')
        ->assertDontSee('PROMAG')
        ->assertSee('Filter')
        ->assertSee('Tidak menemukan obat yang dicari?');
});

it('filters products by category and shows active filter chip', function (): void {
    $digestion = Category::factory()->create(['name' => 'Pencernaan', 'slug' => 'pencernaan']);
    Product::factory()->for($digestion)->create(['name' => 'PROMAG']);
    Product::factory()->create(['name' => 'VITAMIN C 500 MG']);

    $this->get(route('catalog.search', ['categories' => ['pencernaan']]))
        ->assertSuccessful()
        ->assertSee('PROMAG')
        ->assertDontSee('VITAMIN C 500 MG')
        ->assertSee('Pencernaan')
        ->assertSee('Hapus semua');
});

it('sorts products alphabetically when name_asc is selected', function (): void {
    foreach (['IBUPROFEN', 'ANTASIDA DOEN', 'CTM 4 MG'] as $name) {
        Product::factory()->create(['name' => $name]);
    }

    $this->get(route('catalog.search', ['sort' => 'name_asc']))
        ->assertSuccessful()
        ->assertSeeInOrder(['ANTASIDA DOEN', 'CTM 4 MG', 'IBUPROFEN']);
});

it('validates sort and per_page query parameters', function (): void {
    $this->get(route('catalog.search', ['sort' => 'invalid_sort']))
        ->assertSessionHasErrors('sort');

    $this->get(route('catalog.search', ['per_page' => 999]))
        ->assertSessionHasErrors('per_page');
});

it('includes the interactive search modal markup on the search results page', function (): void {
    $this->get(route('catalog.search', ['q' => 'para']))
        ->assertSuccessful()
        ->assertSee('PENCARIAN TERAKHIR')
        ->assertSee('PENCARIAN POPULER')
        ->assertSee('TELUSURI KATEGORI')
        ->assertSee('KATA KUNCI TERKAIT');
});

it('returns live product suggestions with names starting with the keyword first', function (): void {
    foreach (['ASAM MEFENAMAT PARA', 'PARACETAMOL 500 MG', 'PARACETAMOL SIRUP', 'PARAMEX', 'PARASOL', 'PROMAG'] as $name) {
        Product::factory()->create(['name' => $name]);
    }

    $this->getJson(route('catalog.suggestions', ['q' => 'para']))
        ->assertSuccessful()
        ->assertJsonCount(4, 'products')
        ->assertJsonPath('total', 5)
        ->assertJsonPath('products.0.name', 'PARACETAMOL 500 MG');
});
