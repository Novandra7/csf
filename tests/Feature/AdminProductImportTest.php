<?php

use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

/**
 * Build an .xlsx upload with shared strings, like the stock export.
 *
 * @param  array<string, list<list<string|int|null>>>  $sheets
 */
function stockSpreadsheet(array $sheets): UploadedFile
{
    $sharedStrings = [];
    $path = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $workbookSheets = '';
    $relationships = '';
    $sheetNumber = 0;

    foreach ($sheets as $sheetName => $rows) {
        $sheetNumber++;
        $rowsXml = '';

        foreach ($rows as $rowIndex => $values) {
            $rowNumber = $rowIndex + 1;
            $cellsXml = '';

            foreach (array_values($values) as $columnIndex => $value) {
                $reference = chr(65 + $columnIndex).$rowNumber;

                if (is_int($value)) {
                    $cellsXml .= "<c r=\"{$reference}\"><v>{$value}</v></c>";
                } elseif ($value !== null) {
                    $sharedStrings[] = htmlspecialchars($value, ENT_XML1);
                    $cellsXml .= "<c r=\"{$reference}\" t=\"s\"><v>".(count($sharedStrings) - 1).'</v></c>';
                }
            }

            $rowsXml .= "<row r=\"{$rowNumber}\">{$cellsXml}</row>";
        }

        $zip->addFromString("xl/worksheets/sheet{$sheetNumber}.xml", '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$rowsXml.'</sheetData></worksheet>');
        $workbookSheets .= "<sheet name=\"{$sheetName}\" sheetId=\"{$sheetNumber}\" r:id=\"rId{$sheetNumber}\"/>";
        $relationships .= "<Relationship Id=\"rId{$sheetNumber}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$sheetNumber}.xml\"/>";
    }

    $zip->addFromString('xl/workbook.xml', '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>'.$workbookSheets.'</sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.$relationships.'</Relationships>');
    $zip->addFromString('xl/sharedStrings.xml', '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><si><t>'.implode('</t></si><si><t>', $sharedStrings).'</t></si></sst>');
    $zip->close();

    return new UploadedFile($path, 'stok.xlsx', test: true);
}

it('creates new products from every stock sheet and skips existing ones', function (): void {
    $ifars = Manufacturer::factory()->create(['name' => 'IFARS']);
    Product::factory()->for($ifars)->create(['code' => '3964', 'name' => 'ACIFAR LAMA', 'stock' => 5]);

    $spreadsheet = stockSpreadsheet([
        'Export Summary' => [['This document was exported from Numbers.']],
        'Worksheet' => [
            ['Stock PT. CAHAYA SINTESA FARMA 12-11-2026'],
            ['Kode', 'Nama Produk', 'Kelompok', 'Stock', 'Satuan', 'Hna', 'HNA+PPN'],
            [2733, 'ACDAT  CR 5G ', 'Ifars', 67, 'c tube', 11066, 12284],
            [3964, 'ACIFAR 400MG KAPL @100', 'IFARS', 64, 'BOX', 32462, 36033],
            [4001, "ACNOL 10'S", 'LAIN-LAIN', 3, 'PCS', 0, 0],
            [null, null, null, null, null, null, null],
        ],
        'non dot' => [
            ['STOCK NON DOT PT. CAHAYA SINTESA FARMA 16-07-2026'],
            ['No', 'Nama Produk', 'Kelompok', 'Stock', 'Satuan', 'Hna', 'Hna+Ppn'],
            [1, 'ACNOL 10S', 'LAIN-LAIN', 0, 'PCS', 0, 0],
            [2, 'ACDAT CR 5G', 'IFARS', 999, 'TUBE', 0, 0],
        ],
    ]);

    $this->post(route('admin.products.import'), ['spreadsheet' => $spreadsheet])
        ->assertRedirect(route('admin.products.index'))
        ->assertSessionHas('status', 'Import selesai: 3 produk baru, 2 produk sudah ada dilewati.');

    expect(Product::query()->where('code', '3964')->sole())
        ->name->toBe('ACIFAR LAMA')
        ->stock->toBe(5);

    expect(Product::query()->where('code', '2733')->sole())
        ->name->toBe('ACDAT CR 5G')
        ->unit->toBe('C TUBE')
        ->stock->toBe(67)
        ->is_non_dot->toBeTrue()
        ->manufacturer_id->toBe($ifars->id);

    expect(Product::query()->where('name', 'ACNOL 10S')->sole())
        ->code->toBeNull()
        ->slug->toBe('acnol-10s-2')
        ->is_non_dot->toBeTrue();

    expect(Manufacturer::query()->pluck('name')->sort()->values()->all())->toBe(['IFARS', 'LAIN-LAIN']);
});

it('rejects the whole file when a row has an invalid stock', function (): void {
    $spreadsheet = stockSpreadsheet([
        'Worksheet' => [
            ['Kode', 'Nama Produk', 'Kelompok', 'Stock', 'Satuan'],
            [2733, 'ACDAT CR 5G', 'IFARS', 67, 'TUBE'],
            [3363, 'ACETYLCYSTEINE', 'YARINDO', 'banyak', 'BOX'],
        ],
    ]);

    $this->post(route('admin.products.import'), ['spreadsheet' => $spreadsheet])
        ->assertSessionHasErrors(['spreadsheet' => 'Sheet "Worksheet" baris 3: stok "banyak" harus angka 0 sampai 1.000.000.']);

    expect(Product::query()->count())->toBe(0);
});

it('rejects files without a stock report sheet', function (): void {
    $spreadsheet = stockSpreadsheet(['Sheet1' => [['Nama', 'Harga'], ['ACDAT', 1000]]]);

    $this->post(route('admin.products.import'), ['spreadsheet' => $spreadsheet])
        ->assertSessionHasErrors(['spreadsheet' => 'Tidak ada sheet dengan kolom Nama Produk, Kelompok, Stock, dan Satuan.']);

    $this->post(route('admin.products.import'), ['spreadsheet' => UploadedFile::fake()->create('stok.csv', 1)])
        ->assertSessionHasErrors('spreadsheet');
});
