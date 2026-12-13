<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class AdminProductExportController extends Controller
{
    private const string CALL_CENTER = 'Call Center : 08115510808';

    /**
     * Download every product as a stock report shaped like "data katalog.xlsx": a "Worksheet"
     * sheet with all products and a "non dot" sheet with the non-prescription ones. The file
     * can be imported again. Price columns are left out because products have no price yet.
     */
    public function __invoke(): BinaryFileResponse
    {
        $products = Product::query()->with('manufacturer:id,name')->orderBy('name')->get();
        // The pharmacy is in Samarinda, so dates follow WITA rather than the app's UTC clock.
        $exportedAt = now('Asia/Makassar');
        $date = $exportedAt->format('d-m-Y');

        $sheets = [
            'Worksheet' => $this->sheetXml(
                "Stock PT. CAHAYA SINTESA FARMA {$date}",
                ['Kode', 'Nama Produk', 'Kelompok', 'Stock', 'Satuan'],
                $products->map(fn (Product $product): array => [$product->code, ...$this->productCells($product)]),
            ),
            'non dot' => $this->sheetXml(
                "STOCK NON DOT PT. CAHAYA SINTESA FARMA {$date}",
                ['No', 'Nama Produk', 'Kelompok', 'Stock', 'Satuan'],
                $products->where('is_non_dot', true)->values()
                    ->map(fn (Product $product, int $index): array => [$index + 1, ...$this->productCells($product)]),
            ),
        ];

        $sheets = ['Export Summary' => $this->summarySheetXml(array_keys($sheets), $exportedAt->format('d-m-Y H:i').' WITA'), ...$sheets];

        $path = tempnam(sys_get_temp_dir(), 'export');
        $this->writeWorkbook($path, $sheets);

        return response()
            ->download($path, "data katalog {$date}.xlsx", [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend();
    }

    /**
     * @return list<string|int>
     */
    private function productCells(Product $product): array
    {
        return [$product->name, $product->manufacturer->name, $product->stock, $product->unit];
    }

    /**
     * @param  list<string>  $headers
     * @param  Collection<int, list<string|int|null>>  $rows
     */
    private function sheetXml(string $title, array $headers, Collection $rows): string
    {
        $lastColumn = chr(64 + count($headers));
        $rowsXml = $this->rowXml(1, [$title], style: 1)
            .$this->rowXml(2, [self::CALL_CENTER])
            .$this->rowXml(3, $headers, style: 2);

        foreach ($rows as $index => $values) {
            $rowsXml .= $this->rowXml($index + 4, $values);
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="3" topLeftCell="A4" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><sheetFormatPr defaultRowHeight="14.5"/>'
            .'<cols><col min="1" max="1" width="9" customWidth="1"/><col min="2" max="2" width="42" customWidth="1"/>'
            .'<col min="3" max="3" width="24" customWidth="1"/><col min="4" max="5" width="9" customWidth="1"/></cols>'
            ."<sheetData>{$rowsXml}</sheetData>"
            ."<mergeCells count=\"2\"><mergeCell ref=\"A1:{$lastColumn}1\"/><mergeCell ref=\"A2:{$lastColumn}2\"/></mergeCells>"
            .'</worksheet>';
    }

    /**
     * The cover sheet of the source file: a note, then each sheet's name with a link to it.
     *
     * @param  list<string>  $sheetNames
     */
    private function summarySheetXml(array $sheetNames, string $exportedAt): string
    {
        $rowsXml = '<row r="3" ht="50" customHeight="1">'.$this->cellsXml(3, [null, 'This document was exported from the CSF catalog admin. Each table is on its own Excel worksheet.'], style: 3).'</row>'
            .$this->rowXml(5, [null, 'Tanggal export', $exportedAt], style: 3)
            .$this->rowXml(7, [null, 'Sheet Name', 'Table Name', 'Excel Worksheet Name'], style: 4);
        $hyperlinksXml = '';

        foreach ($sheetNames as $index => $sheetName) {
            $nameRow = 9 + $index * 2;
            $linkRow = $nameRow + 1;
            $escapedName = htmlspecialchars($sheetName, ENT_XML1 | ENT_QUOTES, 'UTF-8');

            $rowsXml .= "<row r=\"{$nameRow}\">".$this->cellsXml($nameRow, [null, $sheetName, '', ''], style: 5).'</row>'
                ."<row r=\"{$linkRow}\">".$this->cellsXml($linkRow, [null, '', 'Table 1'], style: 6).$this->cellsXml($linkRow, [null, null, null, $sheetName], style: 7).'</row>';
            $hyperlinksXml .= "<hyperlink ref=\"D{$linkRow}\" location=\"'{$escapedName}'!A1\" display=\"{$escapedName}\"/>";
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0" showGridLines="0"/></sheetViews><sheetFormatPr defaultRowHeight="13"/>'
            .'<cols><col min="1" max="1" width="2" customWidth="1"/><col min="2" max="4" width="30.55" customWidth="1"/></cols>'
            ."<sheetData>{$rowsXml}</sheetData>"
            .'<mergeCells count="1"><mergeCell ref="B3:D3"/></mergeCells>'
            ."<hyperlinks>{$hyperlinksXml}</hyperlinks>"
            .'</worksheet>';
    }

    /**
     * @param  list<string|int|null>  $values
     */
    private function rowXml(int $rowNumber, array $values, int $style = 0): string
    {
        return "<row r=\"{$rowNumber}\">".$this->cellsXml($rowNumber, $values, $style).'</row>';
    }

    /**
     * Cells for one row. Null skips a column; an empty string writes a styled empty cell.
     *
     * @param  list<string|int|null>  $values
     */
    private function cellsXml(int $rowNumber, array $values, int $style = 0): string
    {
        $cellsXml = '';

        foreach ($values as $columnIndex => $value) {
            $reference = chr(65 + $columnIndex).$rowNumber;

            // Digit-only codes are written as numbers, like the source file, so Excel shows no "number stored as text" warning.
            if (is_int($value) || (is_string($value) && preg_match('/^[1-9]\d{0,14}$/', $value))) {
                $cellsXml .= "<c r=\"{$reference}\" s=\"{$style}\"><v>{$value}</v></c>";
            } elseif ($value === '') {
                $cellsXml .= "<c r=\"{$reference}\" s=\"{$style}\"/>";
            } elseif ($value !== null) {
                $text = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cellsXml .= "<c r=\"{$reference}\" s=\"{$style}\" t=\"inlineStr\"><is><t xml:space=\"preserve\">{$text}</t></is></c>";
            }
        }

        return $cellsXml;
    }

    /**
     * @param  array<string, string>  $sheets  Worksheet XML keyed by sheet name.
     */
    private function writeWorkbook(string $path, array $sheets): void
    {
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);

        $overrides = '';
        $workbookSheets = '';
        $relationships = '';
        $sheetNumber = 0;

        foreach ($sheets as $name => $xml) {
            $sheetNumber++;
            $zip->addFromString("xl/worksheets/sheet{$sheetNumber}.xml", $xml);
            $overrides .= "<Override PartName=\"/xl/worksheets/sheet{$sheetNumber}.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>";
            $workbookSheets .= '<sheet name="'.htmlspecialchars($name, ENT_XML1 | ENT_QUOTES, 'UTF-8')."\" sheetId=\"{$sheetNumber}\" r:id=\"rId{$sheetNumber}\"/>";
            $relationships .= "<Relationship Id=\"rId{$sheetNumber}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$sheetNumber}.xml\"/>";
        }

        $stylesId = $sheetNumber + 1;

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .$overrides.'</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            ."<sheets>{$workbookSheets}</sheets></workbook>");
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .$relationships
            ."<Relationship Id=\"rId{$stylesId}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles\" Target=\"styles.xml\"/>"
            .'</Relationships>');
        // Styles: 0 plain, 1 bold centered title, 2 bold bordered header row; 3-7 are the summary sheet note, headings, sheet-name band, table rows and links, copied from the source file.
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="6"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="14"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font><font><sz val="12"/><name val="Calibri"/></font><font><u val="single"/><sz val="12"/><color rgb="FF0000FF"/><name val="Calibri"/></font><font><sz val="14"/><name val="Calibri"/></font></fonts>'
            .'<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF5E88B1"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFEEF3F4"/></patternFill></fill></fills>'
            .'<borders count="2"><border/><border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="8"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="5" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="0" fontId="4" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            .'</styleSheet>');

        $zip->close();
    }
}
