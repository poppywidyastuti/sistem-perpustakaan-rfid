<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class LaporanController extends Controller
{
    /**
     * RIWAYAT & LAPORAN
     */
    public function index(Request $request)
    {
        /*
         * Sinkronkan keterlambatan dan denda terlebih dahulu
         * agar laporan selalu menggunakan data terbaru.
         */
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        $query = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ]);

        // =========================
        // PENCARIAN
        // =========================
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($user) use ($search) {

                    $user->where(
                        'nama',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'nim',
                        'like',
                        '%' . $search . '%'
                    );

                })->orWhereHas(
                    'eksemplar.buku',
                    function ($buku) use ($search) {

                        $buku->where(
                            'judul',
                            'like',
                            '%' . $search . '%'
                        )->orWhere(
                            'kode_buku',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );
            });
        }

        // =========================
        // FILTER TANGGAL MULAI
        // =========================
        if ($request->filled('tanggal_mulai')) {

            $query->whereDate(
                'tanggal_pinjam',
                '>=',
                $request->tanggal_mulai
            );
        }

        // =========================
        // FILTER TANGGAL AKHIR
        // =========================
        if ($request->filled('tanggal_akhir')) {

            $query->whereDate(
                'tanggal_pinjam',
                '<=',
                $request->tanggal_akhir
            );
        }

        // =========================
        // FILTER STATUS PEMINJAMAN
        // =========================
        if ($request->filled('status')) {

            $query->where(
                'status_peminjaman',
                $request->status
            );
        }

        $peminjamans = $query
            ->latest('tanggal_pinjam')
            ->get();

        // =========================
        // REKAP TRANSAKSI
        // =========================
        $totalTransaksi = $peminjamans->count();

        $totalDipinjam = $peminjamans
            ->where('status_peminjaman', 'DIPINJAM')
            ->count();

        $totalTerlambat = $peminjamans
            ->where('status_peminjaman', 'TERLAMBAT')
            ->count();

        $totalDikembalikan = $peminjamans
            ->where('status_peminjaman', 'DIKEMBALIKAN')
            ->count();

        // =========================
        // DENDA SESUAI FILTER
        // =========================
        $totalDendaFilter = $peminjamans
            ->sum('denda');

        // =========================
        // REKAP DENDA GLOBAL
        // =========================
        $totalDendaBelumLunas = Peminjaman::where(
            'status_denda',
            'BELUM_LUNAS'
        )->sum('denda');

        $totalDendaLunas = Peminjaman::where(
            'status_denda',
            'LUNAS'
        )->sum('denda');

        $totalDenda =
            $totalDendaBelumLunas +
            $totalDendaLunas;

        return view(
            'riwayat-laporan.index',
            compact(
                'peminjamans',
                'totalTransaksi',
                'totalDipinjam',
                'totalTerlambat',
                'totalDikembalikan',
                'totalDenda',
                'totalDendaBelumLunas',
                'totalDendaLunas',
                'totalDendaFilter'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL XLSX
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        /*
         * Sinkronkan keterlambatan dan denda sebelum export.
         */
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        $query = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ]);

        // =========================
        // FILTER PENCARIAN
        // =========================
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($user) use ($search) {

                    $user->where(
                        'nama',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'nim',
                        'like',
                        '%' . $search . '%'
                    );

                })->orWhereHas(
                    'eksemplar.buku',
                    function ($buku) use ($search) {

                        $buku->where(
                            'judul',
                            'like',
                            '%' . $search . '%'
                        )->orWhere(
                            'kode_buku',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );
            });
        }

        // =========================
        // FILTER TANGGAL
        // =========================
        if ($request->filled('tanggal_mulai')) {

            $query->whereDate(
                'tanggal_pinjam',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {

            $query->whereDate(
                'tanggal_pinjam',
                '<=',
                $request->tanggal_akhir
            );
        }

        // =========================
        // FILTER STATUS
        // =========================
        if ($request->filled('status')) {

            $query->where(
                'status_peminjaman',
                $request->status
            );
        }

        $data = $query
            ->latest('tanggal_pinjam')
            ->get();

        // =========================
        // BUAT FILE EXCEL
        // =========================
        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Peminjaman');

        // =========================
        // LOGO POLINES
        // =========================
        $logoPath = public_path('images/logo-polines.png');

        if (file_exists($logoPath)) {

            $drawing = new Drawing();

            $drawing->setName('Logo POLINES');
            $drawing->setDescription(
                'Logo Politeknik Negeri Semarang'
            );
            $drawing->setPath($logoPath);
            $drawing->setHeight(75);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(8);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($sheet);
        }

        // =========================
        // JUDUL
        // =========================
        $sheet->mergeCells('B1:L1');

        $sheet->setCellValue(
            'B1',
            'POLITEKNIK NEGERI SEMARANG'
        );

        $sheet->mergeCells('B2:L2');

        $sheet->setCellValue(
            'B2',
            'SISTEM PERPUSTAKAAN'
        );

        $sheet->mergeCells('B3:L3');

        $sheet->setCellValue(
            'B3',
            'LAPORAN DATA PEMINJAMAN BUKU'
        );

        $sheet->getStyle('B1:L3')->applyFromArray([
            'font' => [
                'bold' => true,
                'name' => 'Arial',
            ],
            'alignment' => [
                'horizontal' =>
                    Alignment::HORIZONTAL_CENTER,
                'vertical' =>
                    Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('B1')
            ->getFont()
            ->setSize(15);

        $sheet->getStyle('B2')
            ->getFont()
            ->setSize(13);

        $sheet->getStyle('B3')
            ->getFont()
            ->setSize(12);

        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(23);
        $sheet->getRowDimension(3)->setRowHeight(23);

        // =========================
        // INFORMASI LAPORAN
        // =========================
        $sheet->mergeCells('A5:L5');

        $periode = 'Semua data';

        if (
            $request->filled('tanggal_mulai') &&
            $request->filled('tanggal_akhir')
        ) {

            $periode =
                date(
                    'd/m/Y',
                    strtotime($request->tanggal_mulai)
                )
                . ' s/d '
                . date(
                    'd/m/Y',
                    strtotime($request->tanggal_akhir)
                );

        } elseif ($request->filled('tanggal_mulai')) {

            $periode =
                'Mulai '
                . date(
                    'd/m/Y',
                    strtotime($request->tanggal_mulai)
                );

        } elseif ($request->filled('tanggal_akhir')) {

            $periode =
                'Sampai '
                . date(
                    'd/m/Y',
                    strtotime($request->tanggal_akhir)
                );
        }

        $sheet->setCellValue(
            'A5',
            'Periode: ' . $periode
        );

        $sheet->getStyle('A5')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 10,
                'name' => 'Arial',
            ],
            'alignment' => [
                'horizontal' =>
                    Alignment::HORIZONTAL_LEFT,
            ],
        ]);

        $sheet->mergeCells('A6:L6');

        $sheet->setCellValue(
            'A6',
            'Dicetak: ' . date('d/m/Y H:i')
        );

        $sheet->getStyle('A6')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 10,
                'name' => 'Arial',
            ],
        ]);

        // =========================
        // REKAP
        // =========================
        $sheet->setCellValue(
            'A8',
            'REKAP TRANSAKSI & DENDA'
        );

        $sheet->mergeCells('A8:L8');

        $sheet->getStyle('A8:L8')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'name' => 'Arial',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E8F1FB',
                ],
            ],
            'alignment' => [
                'horizontal' =>
                    Alignment::HORIZONTAL_LEFT,
            ],
        ]);

        $totalTransaksi = $data->count();

        $totalDipinjam = $data
            ->where('status_peminjaman', 'DIPINJAM')
            ->count();

        $totalTerlambat = $data
            ->where('status_peminjaman', 'TERLAMBAT')
            ->count();

        $totalDikembalikan = $data
            ->where('status_peminjaman', 'DIKEMBALIKAN')
            ->count();

        $totalDendaFilter = $data->sum('denda');

        $totalDendaBelumLunas = $data
            ->where('status_denda', 'BELUM_LUNAS')
            ->sum('denda');

        $totalDendaLunas = $data
            ->where('status_denda', 'LUNAS')
            ->sum('denda');

        $sheet->fromArray([
            [
                'Total Transaksi',
                $totalTransaksi,
                'Sedang Dipinjam',
                $totalDipinjam,
                'Terlambat',
                $totalTerlambat,
                'Dikembalikan',
                $totalDikembalikan,
                'Denda Belum Lunas',
                $totalDendaBelumLunas,
                'Denda Lunas',
                $totalDendaLunas,
            ]
        ], null, 'A9');

        $sheet->getStyle('A9:L9')->applyFromArray([
            'font' => [
                'bold' => true,
                'name' => 'Arial',
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' =>
                        Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'D1D5DB',
                    ],
                ],
            ],
            'alignment' => [
                'vertical' =>
                    Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('J9')
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle('L9')
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // =========================
        // HEADER TABEL
        // =========================
        $headerRow = 11;

        $headers = [
            'No',
            'Anggota',
            'NIM',
            'Judul Buku',
            'Kode Buku',
            'No Eksemplar',
            'Tgl Pinjam',
            'Jatuh Tempo',
            'Tgl Kembali',
            'Status',
            'Denda',
            'Status Denda',
        ];

        $sheet->fromArray(
            $headers,
            null,
            'A' . $headerRow
        );

        // =========================
        // STYLE HEADER
        // =========================
        $sheet->getStyle(
            'A' . $headerRow . ':L' . $headerRow
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF',
                ],
                'name' => 'Arial',
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '1F4E78',
                ],
            ],
            'alignment' => [
                'horizontal' =>
                    Alignment::HORIZONTAL_CENTER,
                'vertical' =>
                    Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' =>
                        Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
            ],
        ]);

        $sheet->getRowDimension($headerRow)
            ->setRowHeight(32);

        // =========================
        // ISI DATA
        // =========================
        $rowNumber = $headerRow + 1;

        foreach ($data as $index => $row) {

            $tanggalPinjam = $row->tanggal_pinjam
                ? $row->tanggal_pinjam->format('d/m/Y')
                : '-';

            $tanggalTempo = $row->tanggal_jatuh_tempo
                ? $row->tanggal_jatuh_tempo->format('d/m/Y')
                : '-';

            $tanggalKembali = $row->tanggal_kembali
                ? $row->tanggal_kembali->format('d/m/Y')
                : '-';

            $statusDenda = $row->denda > 0
                ? (
                    $row->status_denda === 'LUNAS'
                        ? 'LUNAS'
                        : 'BELUM LUNAS'
                )
                : '-';

            $sheet->fromArray([
                [
                    $index + 1,
                    $row->user->nama ?? '-',
                    $row->user->nim ?? '-',
                    $row->eksemplar->buku->judul ?? '-',
                    $row->eksemplar->buku->kode_buku ?? '-',
                    $row->eksemplar->no_eksemplar ?? '-',
                    $tanggalPinjam,
                    $tanggalTempo,
                    $tanggalKembali,
                    $row->status_peminjaman ?? '-',
                    (int) ($row->denda ?? 0),
                    $statusDenda,
                ]
            ], null, 'A' . $rowNumber);

            $rowNumber++;
        }

        $lastDataRow = max(
            $headerRow + 1,
            $rowNumber - 1
        );

        // =========================
        // STYLE ISI TABEL
        // =========================
        $sheet->getStyle(
            'A' . ($headerRow + 1) .
            ':L' . $lastDataRow
        )->applyFromArray([
            'font' => [
                'name' => 'Arial',
                'size' => 10,
            ],
            'alignment' => [
                'vertical' =>
                    Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' =>
                        Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'D1D5DB',
                    ],
                ],
            ],
        ]);

        // Nomor
        $sheet->getStyle(
            'A' . ($headerRow + 1) .
            ':A' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // NIM
        $sheet->getStyle(
            'C' . ($headerRow + 1) .
            ':C' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Kode + nomor eksemplar
        $sheet->getStyle(
            'E' . ($headerRow + 1) .
            ':F' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Tanggal
        $sheet->getStyle(
            'G' . ($headerRow + 1) .
            ':I' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Status
        $sheet->getStyle(
            'J' . ($headerRow + 1) .
            ':J' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Denda
        $sheet->getStyle(
            'K' . ($headerRow + 1) .
            ':K' . $lastDataRow
        )->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle(
            'K' . ($headerRow + 1) .
            ':K' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_RIGHT
            );

        // Status Denda
        $sheet->getStyle(
            'L' . ($headerRow + 1) .
            ':L' . $lastDataRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        // Judul buku wrap
        $sheet->getStyle(
            'D' . ($headerRow + 1) .
            ':D' . $lastDataRow
        )->getAlignment()
            ->setWrapText(true);

        // =========================
        // WARNA STATUS PEMINJAMAN
        // =========================
        if ($lastDataRow >= $headerRow + 1) {

            for (
                $r = $headerRow + 1;
                $r <= $lastDataRow;
                $r++
            ) {

                $status = $sheet
                    ->getCell('J' . $r)
                    ->getValue();

                if ($status === 'TERLAMBAT') {

                    $sheet->getStyle('J' . $r)
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => [
                                    'rgb' => 'B91C1C',
                                ],
                            ],
                            'fill' => [
                                'fillType' =>
                                    Fill::FILL_SOLID,
                                'startColor' => [
                                    'rgb' => 'FEE2E2',
                                ],
                            ],
                        ]);

                } elseif ($status === 'DIKEMBALIKAN') {

                    $sheet->getStyle('J' . $r)
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => [
                                    'rgb' => '166534',
                                ],
                            ],
                            'fill' => [
                                'fillType' =>
                                    Fill::FILL_SOLID,
                                'startColor' => [
                                    'rgb' => 'DCFCE7',
                                ],
                            ],
                        ]);

                } elseif ($status === 'DIPINJAM') {

                    $sheet->getStyle('J' . $r)
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => [
                                    'rgb' => '92400E',
                                ],
                            ],
                            'fill' => [
                                'fillType' =>
                                    Fill::FILL_SOLID,
                                'startColor' => [
                                    'rgb' => 'FEF3C7',
                                ],
                            ],
                        ]);
                }

                // =========================
                // WARNA STATUS DENDA
                // =========================
                $statusDenda = $sheet
                    ->getCell('L' . $r)
                    ->getValue();

                if ($statusDenda === 'LUNAS') {

                    $sheet->getStyle('L' . $r)
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => [
                                    'rgb' => '166534',
                                ],
                            ],
                            'fill' => [
                                'fillType' =>
                                    Fill::FILL_SOLID,
                                'startColor' => [
                                    'rgb' => 'DCFCE7',
                                ],
                            ],
                        ]);

                } elseif (
                    $statusDenda === 'BELUM LUNAS'
                ) {

                    $sheet->getStyle('L' . $r)
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => [
                                    'rgb' => 'B91C1C',
                                ],
                            ],
                            'fill' => [
                                'fillType' =>
                                    Fill::FILL_SOLID,
                                'startColor' => [
                                    'rgb' => 'FEE2E2',
                                ],
                            ],
                        ]);
                }
            }
        }

        // =========================
        // TOTAL DENDA
        // =========================
        $totalRow = $lastDataRow + 2;

        $sheet->mergeCells(
            'A' . $totalRow . ':J' . $totalRow
        );

        $sheet->setCellValue(
            'A' . $totalRow,
            'TOTAL DENDA'
        );

        $sheet->setCellValue(
            'K' . $totalRow,
            $totalDendaFilter
        );

        $sheet->getStyle(
            'A' . $totalRow . ':L' . $totalRow
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'name' => 'Arial',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E8F1FB',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' =>
                        Border::BORDER_THIN,
                    'color' => [
                        'rgb' => '9CA3AF',
                    ],
                ],
            ],
        ]);

        $sheet->getStyle(
            'K' . $totalRow
        )->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle(
            'K' . $totalRow
        )->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_RIGHT
            );

        // =========================
        // LEBAR KOLOM
        // =========================
        $widths = [
            'A' => 6,
            'B' => 22,
            'C' => 16,
            'D' => 38,
            'E' => 15,
            'F' => 16,
            'G' => 15,
            'H' => 15,
            'I' => 15,
            'J' => 18,
            'K' => 18,
            'L' => 18,
        ];

        foreach ($widths as $column => $width) {

            $sheet->getColumnDimension($column)
                ->setWidth($width);
        }

        // =========================
        // FREEZE HEADER
        // =========================
        $sheet->freezePane('A12');

        // =========================
        // FILTER EXCEL
        // =========================
        if ($lastDataRow >= $headerRow) {

            $sheet->setAutoFilter(
                'A' . $headerRow .
                ':L' . $lastDataRow
            );
        }

        // =========================
        // PAGE SETUP
        // =========================
        $sheet->getPageSetup()
            ->setOrientation('landscape');

        $sheet->getPageSetup()
            ->setPaperSize(
                \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
            );

        $sheet->getPageSetup()
            ->setFitToWidth(1);

        $sheet->getPageSetup()
            ->setFitToHeight(0);

        $sheet->getPageMargins()
            ->setTop(0.5);

        $sheet->getPageMargins()
            ->setRight(0.3);

        $sheet->getPageMargins()
            ->setLeft(0.3);

        $sheet->getPageMargins()
            ->setBottom(0.5);

        // =========================
        // NAMA FILE
        // =========================
        $filename =
            'Laporan_Peminjaman_' .
            date('Y-m-d_H-i-s') .
            '.xlsx';

        // =========================
        // DOWNLOAD
        // =========================
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            function () use ($writer) {
                $writer->save('php://output');
            },
            $filename,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}