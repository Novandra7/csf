<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the search results page for a keyword query', function (): void {
    $this->get(route('catalog.search', ['q' => 'paracetamol']))
        ->assertSuccessful()
        ->assertSee('Hasil pencarian untuk')
        ->assertSee('paracetamol')
        ->assertSee('Paracetamol Sirup')
        ->assertSee('Filter')
        ->assertSee('Tidak menemukan obat yang dicari?');
});

it('filters products by category and shows active filter chip', function (): void {
    $this->get(route('catalog.search', ['categories' => ['pencernaan']]))
        ->assertSuccessful()
        ->assertSee('Promag')
        ->assertSee('Antasida Doen')
        ->assertDontSee('Vitamin C 500 mg')
        ->assertSee('Pencernaan')
        ->assertSee('Hapus semua');
});

it('filters products by drug class and dosage form', function (): void {
    $this->get(route('catalog.search', ['drug_classes' => ['suplemen']]))
        ->assertSuccessful()
        ->assertSee('Vitamin C 500 mg')
        ->assertDontSee('Paracetamol Sirup');

    $this->get(route('catalog.search', ['dosage_forms' => ['Sirup']]))
        ->assertSuccessful()
        ->assertSee('Paracetamol Sirup')
        ->assertSee('Paracetamol Anak')
        ->assertDontSee('Paracetamol Kaplet');
});

it('sorts products by lowest price first', function (): void {
    $this->get(route('catalog.search', ['sort' => 'price_asc', 'per_page' => 12]))
        ->assertSuccessful()
        ->assertSeeInOrder(['CTM 4 mg', 'Antasida Doen', 'Paracetamol']);
});

it('filters products by min and max price range', function (): void {
    $this->get(route('catalog.search', ['min_price' => 10000, 'max_price' => 15000, 'per_page' => 12]))
        ->assertSuccessful()
        ->assertSee('Paracetamol Sirup')
        ->assertSee('Promag')
        ->assertDontSee('Rp8.500')
        ->assertDontSee('Paracetamol Drops')
        ->assertSee('Rp10.000 - Rp15.000');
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

it('returns live product suggestions for the search modal', function (): void {
    $this->getJson(route('catalog.suggestions', ['q' => 'para']))
        ->assertSuccessful()
        ->assertJsonCount(4, 'products')
        ->assertJsonPath('products.0.name', 'Paracetamol')
        ->assertJsonPath('products.0.shortComposition', '500 mg')
        ->assertJsonPath('products.0.formattedPrice', 'Rp8.500');
});
