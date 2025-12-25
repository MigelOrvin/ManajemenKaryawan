<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class GajiExporter
{
    private const TITLE_FILL = 'B4C6E7';
    private const TOTAL_FILL = 'D9E1F2';
    private const CURRENCY_FORMAT = '"Rp." #,##0';

    /**
     * @param array<int,array<string,mixed>> $rows structured rows per user
     */
    public function export(array $rows, string $rangeLabel): Xlsx
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

        $this->buildOverallSheet($spreadsheet, $rows, $rangeLabel);
        $this->buildDivisionSheets($spreadsheet, $rows);

        return new Xlsx($spreadsheet);
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     */
    private function buildOverallSheet(Spreadsheet $spreadsheet, array $rows, string $rangeLabel): void
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Overall');

        $sheet->setCellValue('A1', $rangeLabel);

        $headers = [
            'Nama', 'Gaji Pokok', 'Uang Makan', 'Uang Aktif', 'Uang Lembur', 'Uang Minggu',
            'Jumlah Hari Kerja', 'Jumlah Hari Lembur', 'Potongan', 'Total Gaji', 'Hutang', 'Divisi',
        ];

        $startCol = 2; // column B
        foreach ($headers as $i => $h) {
            $col = Coordinate::stringFromColumnIndex($startCol + $i);
            $sheet->setCellValue($col.'1', $h);
            $sheet->getStyle($col.'1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $rowNum = 2;
        foreach ($rows as $row) {
            $colIdx = $startCol;
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, $row['nama'] ?? '-');
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['gaji_pokok'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['uang_makan'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['uang_aktif'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['uang_lembur'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['uang_minggu'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['hari_kerja'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['hari_lembur'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['bayar_pinjaman'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['gaji_bersih'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, intval($row['total_pinjaman'] ?? 0));
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx++).$rowNum, $row['departemen'] ?? '-');
            $rowNum++;
        }

        $lastCol = Coordinate::stringFromColumnIndex($startCol + count($headers) - 1);
        $lastRow = max($rowNum - 1, 1);

        $currencyCols = ['C','D','E','F','G','J','K','L'];
        foreach ($currencyCols as $col) {
            $sheet->getStyle($col.'2:'.$col.$lastRow)
                ->getNumberFormat()->setFormatCode(self::CURRENCY_FORMAT);
        }

        $sheet->getStyle('B1:'.$lastCol.$lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFAAAAAA'],
                ],
            ],
        ]);
        $sheet->getStyle('B1:'.$lastCol.'1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE8EEF6');

        $sheet->freezePane('B2');
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     */
    private function buildDivisionSheets(Spreadsheet $spreadsheet, array $rows): void
    {
        $groups = [];
        foreach ($rows as $row) {
            $div = $row['departemen'] ?? 'Tanpa Divisi';
            $divKey = trim($div) === '' ? 'Tanpa Divisi' : $div;
            $groups[$divKey][] = $row;
        }

        $sheetIndex = 1;
        foreach ($groups as $division => $items) {
            $sheet = ($sheetIndex === 1)
                ? $spreadsheet->createSheet()
                : $spreadsheet->createSheet($sheetIndex);
            $sheetIndex++;
            $sheetName = $this->sanitizeSheetName($division);
            $sheet->setTitle($sheetName);

            $blockHeight = 11; // rows per slip block
            $blockWidth = 3;   // columns per slip block
            $colIdx = 1;       // 1-based
            $rowIdx = 1;

            foreach ($items as $item) {
                $this->writeSlipBlock($sheet, $colIdx, $rowIdx, $item);

                $colIdx += $blockWidth;
                if ($colIdx > 9) { // after 3 blocks horizontally, wrap
                    $colIdx = 1;
                    $rowIdx += $blockHeight;
                }
            }
        }
    }

    /**
     * @param array<string,mixed> $data
     */
    private function writeSlipBlock($sheet, int $colIdx, int $rowIdx, array $data): void
    {
        $colA = Coordinate::stringFromColumnIndex($colIdx);
        $colB = Coordinate::stringFromColumnIndex($colIdx + 1);
        $colC = Coordinate::stringFromColumnIndex($colIdx + 2);

        // Header merged
        $sheet->mergeCells($colA.$rowIdx.':'.$colC.$rowIdx);
        $sheet->setCellValue($colA.$rowIdx, 'Slip Gaji');
        $sheet->getStyle($colA.$rowIdx)->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF'.self::TITLE_FILL],
            ],
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFAAAAAA']],
            ],
        ]);

        $labels = [
            'Nama' => ($data['nama'] ?? null) ?: '-',
            'Tempat' => ($data['departemen'] ?? null) ?: '-',
            'Absen' => intval($data['hari_kerja'] ?? 0) ?: '-',
            'Gaji Pokok' => intval($data['gaji_pokok'] ?? 0),
            'Uang Makan' => intval($data['uang_makan'] ?? 0),
            'Uang Aktif' => intval($data['uang_aktif'] ?? 0),
            'Uang Lembur' => intval($data['uang_lembur'] ?? 0),
            'Uang Minggu' => intval($data['uang_minggu'] ?? 0),
            'Hutang' => intval($data['total_pinjaman'] ?? 0),
            'Total' => intval($data['gaji_bersih'] ?? 0),
        ];

        $r = $rowIdx + 1;
        foreach ($labels as $label => $val) {
            // Label column (always bold, centered)
            $sheet->setCellValue($colA.$r, $label);
            $sheet->getStyle($colA.$r)->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            
            // Colon column (centered)
            $sheet->setCellValue($colB.$r, ':');
            $sheet->getStyle($colB.$r)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            
            // Value column
            $isCurrency = !in_array($label, ['Nama', 'Tempat', 'Absen']);
            
            if ($isCurrency) {
                // Format currency as "Rp. " prefix with number
                $numVal = is_numeric($val) ? intval($val) : 0;
                if ($numVal === 0) {
                    $sheet->setCellValue($colC.$r, '-');
                    $sheet->getStyle($colC.$r)->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER);
                } else {
                    $sheet->setCellValue($colC.$r, 'Rp. '.number_format($numVal, 0, ',', '.'));
                    $sheet->getStyle($colC.$r)->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }
            } else {
                $sheet->setCellValue($colC.$r, $val);
                $sheet->getStyle($colC.$r)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);
            }
            
            // Bold for Total row
            if ($label === 'Total') {
                $sheet->getStyle($colA.$r.':'.$colC.$r)->getFont()->setBold(true);
                $sheet->getStyle($colA.$r.':'.$colC.$r)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FF'.self::TOTAL_FILL);
            }
            $r++;
        }

        // Borders
        $sheet->getStyle($colA.$rowIdx.':'.$colC.($rowIdx + 10))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFAAAAAA'],
                ],
            ],
        ]);
        
        // Column widths: A=131px≈19chars, B=23px≈3chars, C=160px≈23chars
        $sheet->getColumnDimension($colA)->setWidth(19);
        $sheet->getColumnDimension($colB)->setWidth(3);
        $sheet->getColumnDimension($colC)->setWidth(23);
    }

    private function sanitizeSheetName(string $name): string
    {
        $clean = preg_replace('/[\/*?:\[\]]/', ' ', $name) ?? 'Sheet';
        $clean = trim($clean) === '' ? 'Sheet' : trim($clean);
        return mb_substr($clean, 0, 31);
    }
}
