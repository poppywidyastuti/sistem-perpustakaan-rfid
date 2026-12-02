<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class BukuExport implements
    FromArray,
    WithCustomStartCell,
    WithDrawings,
    WithEvents
{
    public function array(): array
    {
        $bukus = Buku::orderBy('kode_buku')->get();

        $data = [];

        foreach ($bukus as $index => $buku) {
            $data[] = [
                $index + 1,
                (string) $buku->kode_buku,
                $buku->judul,
                $buku->penulis,
                $buku->penerbit,
                $buku->tahun_terbit,
                $buku->kategori,
                $buku->harga_buku,
                $buku->created_at
                    ? $buku->created_at->format('d-m-Y H:i')
                    : '-',
            ];
        }

        return $data;
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function drawings(): array
    {
        $path = public_path('images/logo-polines.png');

        if (!file_exists($path)) {
            return [];
        }

        $logo = new Drawing();
        $logo->setName('Logo Polines');
        $logo->setDescription('Logo Politeknik Negeri Semarang');
        $logo->setPath($path);
        $logo->setHeight(75);
        $logo->setCoordinates('A1');
        $logo->setOffsetX(10);
        $logo->setOffsetY(5);

        return [$logo];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $jumlah = Buku::count();
                $lastRow = max(6, $jumlah + 6);

                // =========================
                // IDENTITAS LAPORAN
                // =========================

                $sheet->mergeCells('B1:I1');
                $sheet->setCellValue(
                    'B1',
                    'POLITEKNIK NEGERI SEMARANG'
                );

                $sheet->mergeCells('B2:I2');
                $sheet->setCellValue(
                    'B2',
                    'Sistem Perpustakaan RFID'
                );

                $sheet->mergeCells('B3:I3');
                $sheet->setCellValue(
                    'B3',
                    'DATA KOLEKSI BUKU PERPUSTAKAAN'
                );

                $sheet->mergeCells('A4:I4');
                $sheet->setCellValue(
                    'A4',
                    'Diekspor: ' . now()->format('d-m-Y H:i')
                );

                // =========================
                // HEADER TABEL
                // =========================

                $headers = [
                    'NO',
                    'KODE BUKU',
                    'JUDUL BUKU',
                    'PENULIS',
                    'PENERBIT',
                    'TAHUN TERBIT',
                    'KATEGORI',
                    'HARGA BUKU',
                    'TANGGAL TERDAFTAR',
                ];

                foreach ($headers as $index => $header) {
                    $column = chr(65 + $index);
                    $sheet->setCellValue($column . '6', $header);
                }

                // =========================
                // TINGGI BARIS
                // =========================

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(26);
                $sheet->getRowDimension(3)->setRowHeight(30);
                $sheet->getRowDimension(4)->setRowHeight(23);
                $sheet->getRowDimension(5)->setRowHeight(10);
                $sheet->getRowDimension(6)->setRowHeight(32);

                // =========================
                // JUDUL POLINES
                // =========================

                $sheet->getStyle('B1:I1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => '000000'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // SUBJUDUL
                $sheet->getStyle('B2:I2')->applyFromArray([
                    'font' => [
                        'size' => 12,
                        'color' => ['rgb' => '000000'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // NAMA LAPORAN
                $sheet->getStyle('B3:I3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => '000000'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // TANGGAL EXPORT
                $sheet->getStyle('A4:I4')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 10,
                        'color' => ['rgb' => '555555'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // =========================
                // STYLE HEADER
                // =========================

                $sheet->getStyle('A6:I6')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4338CA'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // =========================
                // BORDER TABEL
                // =========================

                $sheet->getStyle("A6:I{$lastRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'D0D0D0'],
                            ],
                            'outline' => [
                                'borderStyle' => Border::BORDER_MEDIUM,
                                'color' => ['rgb' => '999999'],
                            ],
                        ],
                    ]);

                // =========================
                // STYLE ISI DATA
                // =========================

                if ($lastRow >= 7) {

                    $sheet->getStyle("A7:I{$lastRow}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);

                    $sheet->getStyle("A7:A{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // KODE BUKU SEBAGAI TEXT
                    $sheet->getStyle("B7:B{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('@');

                    // FORMAT HARGA
                    $sheet->getStyle("H7:H{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    // WARNA BARIS SELANG-SELING
                    for ($row = 7; $row <= $lastRow; $row++) {

                        $sheet->getRowDimension($row)
                            ->setRowHeight(24);

                        if ($row % 2 == 0) {
                            $sheet->getStyle("A{$row}:I{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()
                                ->setRGB('F2F5FC');
                        }
                    }
                }

                // =========================
                // LEBAR KOLOM
                // =========================

                $widths = [
                    'A' => 8,
                    'B' => 20,
                    'C' => 38,
                    'D' => 25,
                    'E' => 25,
                    'F' => 15,
                    'G' => 20,
                    'H' => 20,
                    'I' => 25,
                ];

                foreach ($widths as $column => $width) {
                    $sheet->getColumnDimension($column)
                        ->setWidth($width);
                }

                // =========================
                // PENGATURAN EXCEL
                // =========================

                $sheet->freezePane('A7');
                $sheet->setAutoFilter("A6:I{$lastRow}");
                $sheet->setShowGridLines(true);

                // =========================
                // PENGATURAN CETAK
                // =========================

                $sheet->getPageSetup()
                    ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(PageSetup::PAPERSIZE_A4)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);

                $sheet->getPageSetup()->setFitToPage(true);

                $sheet->getPageMargins()
                    ->setTop(0.5)
                    ->setBottom(0.5)
                    ->setLeft(0.3)
                    ->setRight(0.3);
            },
        ];
    }
}