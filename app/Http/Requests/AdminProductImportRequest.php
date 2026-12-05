<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use ZipArchive;

class AdminProductImportRequest extends FormRequest
{
    private const string SPREADSHEET_NAMESPACE = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const string RELATIONSHIP_NAMESPACE = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    /**
     * Header labels mapped to row keys. Kode is optional, the rest are required.
     *
     * @var array<string, string>
     */
    private const array HEADER_COLUMNS = [
        'KODE' => 'code',
        'NAMA PRODUK' => 'name',
        'KELOMPOK' => 'manufacturer',
        'STOCK' => 'stock',
        'STOK' => 'stock',
        'SATUAN' => 'unit',
    ];

    private const array REQUIRED_COLUMNS = ['name', 'manufacturer', 'stock', 'unit'];

    /**
     * Header rows are searched only near the top, below title lines.
     */
    private const int HEADER_SEARCH_ROWS = 10;

    /**
     * Largest uncompressed XML part read into memory, so a small zip cannot expand into gigabytes.
     */
    private const int MAX_PART_BYTES = 50 * 1024 * 1024;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'spreadsheet' => ['required', 'file', 'extensions:xlsx', 'max:5120'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'spreadsheet' => 'file excel',
        ];
    }

    /**
     * Product rows from every sheet that has the stock-report header.
     * A sheet named "non dot" marks its products as non-prescription.
     *
     * @return list<array{code: ?string, name: string, manufacturer: string, stock: int, unit: string, is_non_dot: bool}>
     *
     * @throws ValidationException
     */
    public function productRows(): array
    {
        $zip = new ZipArchive;

        if ($zip->open($this->file('spreadsheet')->getRealPath()) !== true) {
            $this->fail('File bukan file Excel (.xlsx) yang valid.');
        }

        try {
            $sharedStrings = $this->readSharedStrings($zip);
            $rows = [];

            foreach ($this->readSheetPaths($zip) as $sheetName => $sheetPath) {
                $sheet = $this->readXml($zip, $sheetPath);

                if ($sheet !== null) {
                    array_push($rows, ...$this->readSheetRows($sheet, $sheetName, $sharedStrings));
                }
            }
        } finally {
            $zip->close();
        }

        if ($rows === []) {
            $this->fail('Tidak ada sheet dengan kolom Nama Produk, Kelompok, Stock, dan Satuan.');
        }

        return $rows;
    }

    /**
     * @param  list<string>  $sharedStrings
     * @return list<array{code: ?string, name: string, manufacturer: string, stock: int, unit: string, is_non_dot: bool}>
     */
    private function readSheetRows(SimpleXMLElement $sheet, string $sheetName, array $sharedStrings): array
    {
        $columns = null;
        $rows = [];
        // shortcut: non-prescription is detected from the sheet name used in the stock export; add a column if the format changes.
        $isNonDot = mb_strtolower(trim($sheetName)) === 'non dot';

        foreach ($sheet->sheetData->row as $row) {
            $rowNumber = (int) $row['r'];
            $cells = $this->readCells($row, $sharedStrings);

            if ($columns === null) {
                if ($rowNumber > self::HEADER_SEARCH_ROWS) {
                    return [];
                }

                $columns = $this->matchHeaderColumns($cells);

                continue;
            }

            $values = array_map(fn (string $column): string => $cells[$column] ?? '', $columns);
            $name = preg_replace('/\s+/u', ' ', trim($values['name']));

            if ($name === '') {
                continue;
            }

            $location = "Sheet \"{$sheetName}\" baris {$rowNumber}";
            $stock = $values['stock'];

            if (! preg_match('/^\d+(\.0+)?$/', $stock) || (int) $stock > 1_000_000) {
                $this->fail("{$location}: stok \"{$stock}\" harus angka 0 sampai 1.000.000.");
            }

            if (trim($values['manufacturer']) === '' || trim($values['unit']) === '') {
                $this->fail("{$location}: kelompok dan satuan wajib diisi.");
            }

            $code = preg_replace('/\.0+$/', '', trim($values['code'] ?? '')) ?: null;

            if (mb_strlen($name) > 255 || mb_strlen((string) $code) > 20) {
                $this->fail("{$location}: nama maksimal 255 karakter dan kode maksimal 20 karakter.");
            }

            $rows[] = [
                'code' => $code,
                'name' => $name,
                'manufacturer' => trim($values['manufacturer']),
                'stock' => (int) $stock,
                'unit' => mb_strtoupper(trim($values['unit'])),
                'is_non_dot' => $isNonDot,
            ];
        }

        return $rows;
    }

    /**
     * Column letters keyed by row key, or null when this row is not the header.
     *
     * @param  array<string, string>  $cells
     * @return array<string, string>|null
     */
    private function matchHeaderColumns(array $cells): ?array
    {
        $columns = [];

        foreach ($cells as $column => $label) {
            $key = self::HEADER_COLUMNS[mb_strtoupper(trim($label))] ?? null;

            if ($key !== null) {
                $columns[$key] = $column;
            }
        }

        return array_diff(self::REQUIRED_COLUMNS, array_keys($columns)) === [] ? $columns : null;
    }

    /**
     * Cell text keyed by column letter.
     *
     * @param  list<string>  $sharedStrings
     * @return array<string, string>
     */
    private function readCells(SimpleXMLElement $row, array $sharedStrings): array
    {
        $cells = [];

        foreach ($row->c as $cell) {
            $column = preg_replace('/\d+/', '', (string) $cell['r']);

            $cells[$column] = match ((string) $cell['t']) {
                's' => $sharedStrings[(int) $cell->v] ?? '',
                'inlineStr' => $this->joinText($cell->is),
                default => (string) $cell->v,
            };
        }

        return $cells;
    }

    /**
     * @return list<string>
     */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $strings = $this->readXml($zip, 'xl/sharedStrings.xml');

        if ($strings === null) {
            return [];
        }

        $values = [];

        foreach ($strings->si as $item) {
            $values[] = $this->joinText($item);
        }

        return $values;
    }

    /**
     * Worksheet paths inside the archive keyed by sheet name, in workbook order.
     *
     * @return array<string, string>
     */
    private function readSheetPaths(ZipArchive $zip): array
    {
        $workbook = $this->readXml($zip, 'xl/workbook.xml');
        $relationships = $this->readXml($zip, 'xl/_rels/workbook.xml.rels');

        if ($workbook === null || $relationships === null) {
            $this->fail('File bukan file Excel (.xlsx) yang valid.');
        }

        $targets = [];

        foreach ($relationships->Relationship as $relationship) {
            $target = (string) $relationship['Target'];
            $targets[(string) $relationship['Id']] = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/'.$target;
        }

        $paths = [];

        foreach ($workbook->sheets->sheet as $sheet) {
            $relationshipId = (string) $sheet->attributes(self::RELATIONSHIP_NAMESPACE)['id'];

            if (isset($targets[$relationshipId])) {
                $paths[(string) $sheet['name']] = $targets[$relationshipId];
            }
        }

        return $paths;
    }

    private function readXml(ZipArchive $zip, string $path): ?SimpleXMLElement
    {
        $size = $zip->statName($path)['size'] ?? 0;

        if ($size > self::MAX_PART_BYTES) {
            $this->fail('Isi file Excel terlalu besar untuk diproses.');
        }

        $contents = $zip->getFromName($path);

        if ($contents === false) {
            return null;
        }

        $xml = simplexml_load_string($contents, options: LIBXML_NONET);

        return $xml === false ? null : $xml;
    }

    /**
     * Join every text run of a string item, including rich text.
     */
    private function joinText(SimpleXMLElement $element): string
    {
        $element->registerXPathNamespace('m', self::SPREADSHEET_NAMESPACE);

        return implode('', array_map('strval', $element->xpath('.//m:t') ?: []));
    }

    /**
     * @throws ValidationException
     */
    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['spreadsheet' => $message]);
    }
}
