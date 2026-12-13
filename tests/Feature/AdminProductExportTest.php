<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

/**
 * Download the export and return the archive path.
 */
function downloadExport(): string
{
    $response = test()->get(route('admin.products.export'))->assertSuccessful();

    expect($response->headers->get('content-disposition'))->toContain('data katalog '.now('Asia/Makassar')->format('d-m-Y').'.xlsx');

    return $response->getFile()->getPathname();
}

it('exports a summary sheet, every product, and the non-prescription ones on separate sheets', function (): void {
    // 23:30 UTC is already the next morning in Samarinda (WITA).
    $this->travelTo(now()->setTimezone('UTC')->setDate(2026, 12, 13)->setTime(23, 30));
    $manufacturer = Manufacturer::factory()->create(['name' => 'IFARS']);
    Product::factory()->for($manufacturer)->create(['code' => '2733', 'name' => 'ACDAT CR 5G', 'stock' => 67, 'unit' => 'C TUBE', 'is_non_dot' => false]);
    Product::factory()->for($manufacturer)->create(['code' => null, 'name' => 'BETADINE & CO', 'stock' => 5, 'unit' => 'BOTOL', 'is_non_dot' => true]);

    $zip = new ZipArchive;
    $zip->open(downloadExport());
    $workbook = $zip->getFromName('xl/workbook.xml');
    $summary = $zip->getFromName('xl/worksheets/sheet1.xml');
    $allProducts = $zip->getFromName('xl/worksheets/sheet2.xml');
    $nonDotProducts = $zip->getFromName('xl/worksheets/sheet3.xml');
    $zip->close();

    expect($workbook)->toContain('name="Export Summary"', 'name="Worksheet"', 'name="non dot"')
        ->and($summary)->toContain('Tanggal export', '14-12-2026 07:30 WITA', 'Sheet Name', 'location="\'Worksheet\'!A1"', 'location="\'non dot\'!A1"')
        ->and($allProducts)->toContain('Stock PT. CAHAYA SINTESA FARMA 14-12-2026', '<t xml:space="preserve">Kode</t>', '<c r="A4" s="0"><v>2733</v></c>', 'ACDAT CR 5G', 'BETADINE &amp; CO')
        ->and($nonDotProducts)->toContain('STOCK NON DOT', '<c r="A4" s="0"><v>1</v></c>', 'BETADINE &amp; CO')
        ->and($nonDotProducts)->not->toContain('ACDAT CR 5G');
});

it('produces a file the import accepts without creating duplicates', function (): void {
    Product::factory()->count(3)->create();
    Product::factory()->create(['is_non_dot' => true]);

    $export = UploadedFile::fake()->createWithContent('export.xlsx', file_get_contents(downloadExport()));

    $this->post(route('admin.products.import'), ['spreadsheet' => $export])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Import selesai: 0 produk baru, 5 produk sudah ada dilewati.');

    expect(Product::query()->count())->toBe(4);
});
