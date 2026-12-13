<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
    Storage::fake('public');
});

it('filters products by search query, manufacturer, stock status, and dot type', function (): void {
    $ifars = Manufacturer::factory()->create(['name' => 'IFARS']);
    $sanbe = Manufacturer::factory()->create(['name' => 'SANBE']);
    Product::factory()->for($ifars)->create(['name' => 'ACDAT CR 5G', 'code' => '2733']);
    Product::factory()->for($ifars)->lowStock()->create(['name' => 'ACIFAR CR 5 GR']);
    Product::factory()->for($sanbe)->create(['name' => 'EFLAGEN 25MG', 'is_non_dot' => true]);

    $this->get(route('admin.products.index', ['q' => '2733']))
        ->assertSuccessful()
        ->assertSee('ACDAT CR 5G')
        ->assertDontSee('ACIFAR CR 5 GR');

    $this->get(route('admin.products.index', ['manufacturer' => $sanbe->id]))
        ->assertSee('EFLAGEN 25MG')
        ->assertDontSee('ACDAT CR 5G');

    $this->get(route('admin.products.index', ['status' => 'low']))
        ->assertSee('ACIFAR CR 5 GR')
        ->assertDontSee('ACDAT CR 5G');

    $this->get(route('admin.products.index', ['jenis' => 'non-dot']))
        ->assertSee('EFLAGEN 25MG')
        ->assertDontSee('ACDAT CR 5G');

    $this->get(route('admin.products.index', ['jenis' => 'dot']))
        ->assertSee('ACDAT CR 5G')
        ->assertDontSee('EFLAGEN 25MG');

    $this->get(route('admin.products.index', ['jenis' => 'resep']))
        ->assertSessionHasErrors('jenis');
});

it('creates a product with an uploaded image', function (): void {
    $manufacturer = Manufacturer::factory()->create();

    $this->post(route('admin.products.store'), [
        'image' => UploadedFile::fake()->image('acdat.png'),
        'code' => '2733',
        'unit' => 'box',
        'name' => 'ACDAT CR 5G',
        'manufacturer_id' => $manufacturer->id,
        'stock' => 67,
    ])->assertRedirect(route('admin.products.index'));

    $product = Product::query()->sole();

    expect($product)
        ->name->toBe('ACDAT CR 5G')
        ->slug->toBe('acdat-cr-5g')
        ->unit->toBe('BOX')
        ->stock->toBe(67);
    Storage::disk('public')->assertExists($product->image_path);
});

it('rejects a product without required fields or with a taken name', function (): void {
    $existingProduct = Product::factory()->create();

    $this->post(route('admin.products.store'), ['name' => $existingProduct->name])
        ->assertSessionHasErrors([
            'name' => 'The nama produk has already been taken.',
            'unit' => 'The satuan field is required.',
            'manufacturer_id',
            'stock',
        ]);

    expect(Product::query()->count())->toBe(1);
});

it('updates a product and replaces its previous image', function (): void {
    $product = Product::factory()->create(['image_path' => 'products/old.png']);
    Storage::disk('public')->put('products/old.png', 'old');

    $this->put(route('admin.products.update', $product), [
        'image' => UploadedFile::fake()->image('new.png'),
        'code' => $product->code,
        'unit' => 'TUBE',
        'name' => $product->name,
        'manufacturer_id' => $product->manufacturer_id,
        'stock' => 3,
    ])->assertRedirect();

    $product->refresh();

    expect($product->stock)->toBe(3)->and($product->unit)->toBe('TUBE');
    Storage::disk('public')->assertMissing('products/old.png');
    Storage::disk('public')->assertExists($product->image_path);
});

it('deletes a product together with its image', function (): void {
    $product = Product::factory()->create(['image_path' => 'products/acdat.png']);
    Storage::disk('public')->put('products/acdat.png', 'image');

    $this->delete(route('admin.products.destroy', $product))->assertRedirect();

    $this->assertModelMissing($product);
    Storage::disk('public')->assertMissing('products/acdat.png');
});

it('keeps a suffixed slug when editing a product whose name shares a slug with another', function (): void {
    Product::factory()->create(['name' => "ACNOL 10'S", 'slug' => 'acnol-10s']);
    $product = Product::factory()->create(['name' => 'ACNOL 10S', 'slug' => 'acnol-10s-2']);

    $this->put(route('admin.products.update', $product), [
        'unit' => $product->unit,
        'name' => 'ACNOL 10S',
        'manufacturer_id' => $product->manufacturer_id,
        'stock' => 3,
    ])->assertSessionHasNoErrors();

    expect($product->fresh())->slug->toBe('acnol-10s-2')->stock->toBe(3);

    $this->post(route('admin.products.store'), [
        'unit' => 'PCS',
        'name' => 'ACNOL-10S',
        'manufacturer_id' => $product->manufacturer_id,
        'stock' => 1,
    ])->assertSessionHasNoErrors();

    expect(Product::query()->where('name', 'ACNOL-10S')->value('slug'))->toBe('acnol-10s-3');
});

it('stores product images on the configured product disk', function (): void {
    config(['filesystems.product_disk' => 's3']);
    Storage::fake('s3');

    $this->post(route('admin.products.store'), [
        'image' => UploadedFile::fake()->image('acdat.png'),
        'unit' => 'BOX',
        'name' => 'ACDAT CR 5G',
        'manufacturer_id' => Manufacturer::factory()->create()->id,
        'stock' => 67,
    ])->assertSessionHasNoErrors();

    Storage::disk('s3')->assertExists(Product::query()->sole()->image_path);
    Storage::disk('public')->assertDirectoryEmpty('products');
});
