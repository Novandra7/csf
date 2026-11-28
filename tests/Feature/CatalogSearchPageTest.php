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

it('sorts products alphabetically when name_asc is selected', function (): void {
    $this->get(route('catalog.search', ['sort' => 'name_asc', 'per_page' => 12]))
        ->assertSuccessful()
        ->assertSeeInOrder(['Antasida Doen', 'CTM 4 mg', 'Ibuprofen']);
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
        ->assertJsonPath('products.0.shortComposition', '500 mg');
});
