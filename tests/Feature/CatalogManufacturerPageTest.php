<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the manufacturers page with default pagination', function (): void {
    $this->get(route('catalog.manufacturers'))
        ->assertSuccessful()
        ->assertSee('Katalog Berdasarkan Pabrik')
        ->assertSee('IFARS')
        ->assertSee('ERELA')
        ->assertSee('SANBE')
        ->assertSee('HEXPHARM')
        ->assertSee('Menampilkan 1-12 dari 24 pabrik')
        ->assertSee('Tidak menemukan pabrik yang dicari?');
});

it('filters manufacturers by search query and initial letter', function (): void {
    $this->get(route('catalog.manufacturers', ['q' => 'sanbe']))
        ->assertSuccessful()
        ->assertSee('SANBE')
        ->assertDontSee('HEXPHARM');

    $this->get(route('catalog.manufacturers', ['letter' => 'I']))
        ->assertSuccessful()
        ->assertSee('IFARS')
        ->assertDontSee('ERELA');
});

it('sorts manufacturers alphabetically when name_asc is selected', function (): void {
    $this->get(route('catalog.manufacturers', ['sort' => 'name_asc', 'per_page' => 24]))
        ->assertSuccessful()
        ->assertSeeInOrder(['ACTAVIS', 'BERNOFARM', 'COMBIPHAR']);
});

it('validates invalid letter, sort, and per_page query parameters', function (): void {
    $this->get(route('catalog.manufacturers', ['letter' => 'AB']))
        ->assertSessionHasErrors('letter');

    $this->get(route('catalog.manufacturers', ['sort' => 'invalid_sort']))
        ->assertSessionHasErrors('sort');

    $this->get(route('catalog.manufacturers', ['per_page' => 999]))
        ->assertSessionHasErrors('per_page');
});
