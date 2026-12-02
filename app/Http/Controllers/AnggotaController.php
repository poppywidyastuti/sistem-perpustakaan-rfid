<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = User::where('role', 'ANGGOTA')
            ->latest()
            ->get();

        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'       => 'required|string|max:20|unique:users,nim',
            'nama'      => 'required|string|max:150',
            'kelas'     => 'required|string|max:50',
            'prodi'     => 'nullable|string|max:100',
            'angkatan'  => 'nullable|string|max:10',
            'email'     => 'nullable|email|max:255|unique:users,email',
            'no_hp'     => 'nullable|string|max:20',
            'uid_kartu' => 'nullable|string|max:50|unique:users,uid_kartu',
            'status'    => 'required|in:AKTIF,NONAKTIF',
        ]);

        User::create([
            'nim'       => $validated['nim'],
            'nama'      => $validated['nama'],
            'kelas'     => $validated['kelas'],
            'prodi'     => $validated['prodi'] ?? null,
            'angkatan'  => $validated['angkatan'] ?? null,
            'email'     => $validated['email'] ?? null,
            'no_hp'     => $validated['no_hp'] ?? null,
            'username'  => $validated['nim'],
            'password'  => bcrypt($validated['nim']),
            'uid_kartu' => $validated['uid_kartu'] ?? null,
            'role'      => 'ANGGOTA',
            'status'    => $validated['status'],
        ]);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function show($anggota)
    {
        $dataAnggota = User::where('id_user', $anggota)
            ->where('role', 'ANGGOTA')
            ->firstOrFail();

        $riwayatPeminjaman = Peminjaman::with(['eksemplar.buku'])
            ->where('id_user', $dataAnggota->id_user)
            ->orderByDesc('tanggal_pinjam')
            ->get();

        // Riwayat pengembalian: transaksi yang memiliki tanggal kembali
        $riwayatPengembalian = $riwayatPeminjaman
            ->filter(fn ($item) => !is_null($item->tanggal_kembali))
            ->values();

        // Seluruh transaksi yang memiliki denda
        $riwayatDenda = $riwayatPeminjaman
            ->filter(fn ($item) => (float) $item->denda > 0)
            ->values();

        // Denda yang belum lunas
        $riwayatDendaBelumLunas = $riwayatDenda
            ->filter(fn ($item) => $item->status_denda === 'BELUM_LUNAS')
            ->values();

        return view('anggota.show', [
            'anggota' => $dataAnggota,
            'riwayatPeminjaman' => $riwayatPeminjaman,
            'riwayatPengembalian' => $riwayatPengembalian,
            'riwayatDenda' => $riwayatDenda,
            'riwayatDendaBelumLunas' => $riwayatDendaBelumLunas,

            'totalPeminjaman' => $riwayatPeminjaman->count(),
            'totalPengembalian' => $riwayatPengembalian->count(),

            'jumlahDendaBelumLunas' => $riwayatDendaBelumLunas->count(),
            'nominalDendaBelumLunas' => $riwayatDendaBelumLunas->sum('denda'),
        ]);
    }

    public function edit(User $anggota)
    {
        abort_unless($anggota->role === 'ANGGOTA', 404);

        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        abort_unless($anggota->role === 'ANGGOTA', 404);

        $validated = $request->validate([
            'nim'       => 'required|string|max:20|unique:users,nim,' . $anggota->id_user . ',id_user',
            'nama'      => 'required|string|max:150',
            'kelas'     => 'required|string|max:50',
            'prodi'     => 'nullable|string|max:100',
            'angkatan'  => 'nullable|string|max:10',
            'email'     => 'nullable|email|max:255|unique:users,email,' . $anggota->id_user . ',id_user',
            'no_hp'     => 'nullable|string|max:20',
            'uid_kartu' => 'nullable|string|max:50|unique:users,uid_kartu,' . $anggota->id_user . ',id_user',
            'status'    => 'required|in:AKTIF,NONAKTIF',
        ]);

        $anggota->update([
            'nim'       => $validated['nim'],
            'nama'      => $validated['nama'],
            'kelas'     => $validated['kelas'],
            'prodi'     => $validated['prodi'] ?? null,
            'angkatan'  => $validated['angkatan'] ?? null,
            'email'     => $validated['email'] ?? null,
            'no_hp'     => $validated['no_hp'] ?? null,
            'uid_kartu' => $validated['uid_kartu'] ?? null,
            'status'    => $validated['status'],
        ]);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(User $anggota)
    {
        abort_unless($anggota->role === 'ANGGOTA', 404);

        try {
            $nama = $anggota->nama;
            $anggota->delete();

            return redirect()
                ->route('anggota.index')
                ->with('success', 'Anggota "' . $nama . '" berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus anggota: ' . $e->getMessage(), [
                'id_user' => $anggota->id_user,
            ]);

            return redirect()
                ->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki data transaksi.');
        }
    }

    private function updateSelectedStatus(Request $request, string $status)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ], [
            'ids.required' => 'Pilih minimal satu anggota terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu anggota terlebih dahulu.',
            'ids.*.required' => 'ID anggota tidak valid.',
            'ids.*.integer' => 'ID anggota tidak valid.',
            'ids.*.distinct' => 'Terdapat pilihan anggota yang berulang.',
        ]);

        if (!in_array($status, ['AKTIF', 'NONAKTIF'])) {
            abort(400, 'Status tidak valid.');
        }

        $anggotas = User::where('role', 'ANGGOTA')
            ->whereIn('id_user', $validated['ids'])
            ->get();

        if ($anggotas->isEmpty()) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Data anggota yang dipilih tidak ditemukan.');
        }

        $berhasil = 0;

        foreach ($anggotas as $anggota) {
            if ($anggota->status !== $status) {
                $anggota->update([
                    'status' => $status,
                ]);

                $berhasil++;
            }
        }

        $namaStatus = $status === 'AKTIF' ? 'diaktifkan' : 'dinonaktifkan';

        if ($berhasil === 0) {
            return redirect()
                ->route('anggota.index')
                ->with('success', 'Semua anggota yang dipilih sudah memiliki status ' . $status . '.');
        }

        return redirect()
            ->route('anggota.index')
            ->with('success', $berhasil . ' anggota berhasil ' . $namaStatus . '.');
    }

    public function activateSelected(Request $request)
    {
        return $this->updateSelectedStatus($request, 'AKTIF');
    }

    public function deactivateSelected(Request $request)
    {
        return $this->updateSelectedStatus($request, 'NONAKTIF');
    }

    public function naikKelasOtomatis(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:users,id_user',
        ], [
            'ids.required' => 'Pilih minimal satu anggota terlebih dahulu.',
            'ids.min'      => 'Pilih minimal satu anggota terlebih dahulu.',
            'ids.*.exists' => 'Data anggota tidak valid.',
        ]);

        $anggotas = User::whereIn('id_user', $validated['ids'])
            ->where('role', 'ANGGOTA')
            ->get();

        if ($anggotas->isEmpty()) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Data anggota yang dipilih tidak ditemukan.');
        }

        $berhasil = 0;
        $gagal = [];

        foreach ($anggotas as $anggota) {
            $kelasLama = trim($anggota->kelas ?? '');

            if (empty($kelasLama)) {
                $gagal[] = $anggota->nama . ' (kelas kosong)';
                continue;
            }

            // Logic naik kelas otomatis
            // Contoh: TI-1A → TI-2A | TKJ-2 → TKJ-3 | 1B → 2B
            if (preg_match('/^(.*?)(\d+)(.*)$/', $kelasLama, $matches)) {
                $prefix = $matches[1];       // TI- atau TKJ- atau kosong
                $angka  = (int) $matches[2]; // 1, 2, 3...
                $suffix = $matches[3];       // A, B, atau kosong

                $kelasBaru = $prefix . ($angka + 1) . $suffix;

                $anggota->kelas = $kelasBaru;
                $anggota->save();
                $berhasil++;
            } else {
                $gagal[] = $anggota->nama . ' (format kelas tidak dikenali: ' . $kelasLama . ')';
            }
        }

        $pesan = $berhasil . ' anggota berhasil dinaikkan kelasnya.';

        if (count($gagal) > 0) {
            $pesan .= ' Namun ' . count($gagal) . ' anggota gagal: ' . implode(', ', $gagal);
            return redirect()
                ->route('anggota.index')
                ->with('error', $pesan);
        }

        return redirect()
            ->route('anggota.index')
            ->with('success', $pesan);
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids', []);

        if (!is_array($ids) || count($ids) === 0) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Pilih minimal satu anggota terlebih dahulu.');
        }

        $anggotas = User::where('role', 'ANGGOTA')
            ->whereIn('id_user', $ids)
            ->get();

        $berhasil = 0;
        $gagal = 0;

        foreach ($anggotas as $anggota) {
            try {
                $anggota->delete();
                $berhasil++;
            } catch (\Throwable $e) {
                $gagal++;
                Log::error('Gagal menghapus anggota terpilih: ' . $e->getMessage(), [
                    'id_user' => $anggota->id_user,
                ]);
            }
        }

        if ($berhasil > 0 && $gagal === 0) {
            $pesan = $berhasil . ' anggota berhasil dihapus.';
        } elseif ($berhasil > 0 && $gagal > 0) {
            $pesan = $berhasil . ' anggota berhasil dihapus. ' . $gagal . ' anggota tidak dapat dihapus karena masih memiliki data transaksi.';
        } else {
            $pesan = 'Tidak ada anggota yang dapat dihapus. Data mungkin masih memiliki transaksi.';
        }

        return redirect()
            ->route('anggota.index')
            ->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }

    public function deleteAll()
    {
        $anggotas = User::where('role', 'ANGGOTA')->get();

        if ($anggotas->isEmpty()) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Tidak ada data anggota yang dapat dihapus.');
        }

        $berhasil = 0;
        $gagal = 0;

        foreach ($anggotas as $anggota) {
            try {
                $anggota->delete();
                $berhasil++;
            } catch (\Throwable $e) {
                $gagal++;
                Log::error('Gagal menghapus seluruh anggota: ' . $e->getMessage(), [
                    'id_user' => $anggota->id_user,
                ]);
            }
        }

        if ($berhasil > 0 && $gagal === 0) {
            return redirect()
                ->route('anggota.index')
                ->with('success', 'Semua anggota berhasil dihapus.');
        }

        if ($berhasil > 0 && $gagal > 0) {
            return redirect()
                ->route('anggota.index')
                ->with('success', $berhasil . ' anggota berhasil dihapus. ' . $gagal . ' anggota tidak dapat dihapus karena masih memiliki data transaksi.');
        }

        return redirect()
            ->route('anggota.index')
            ->with('error', 'Semua data anggota tidak dapat dihapus karena masih memiliki data transaksi.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ]);

        try {
            $file = $request->file('file');

            if (!$file || !$file->isValid()) {
                return redirect()
                    ->route('anggota.index')
                    ->with('error', 'File tidak valid atau gagal diupload.');
            }

            $extension = strtolower($file->getClientOriginalExtension());
            $path = $file->getRealPath();
            $rows = [];

            if (in_array($extension, ['csv', 'txt'])) {
                $handle = fopen($path, 'r');

                if ($handle === false) {
                    return redirect()
                        ->route('anggota.index')
                        ->with('error', 'Gagal membuka file CSV.');
                }

                $rowIndex = 1;

                while (($data = fgetcsv($handle, 0, ',')) !== false) {
                    $row = [];
                    $col = 'A';

                    foreach ($data as $value) {
                        $row[$col] = $value;
                        $col++;
                    }

                    $rows[$rowIndex] = $row;
                    $rowIndex++;
                }

                fclose($handle);
            } else {
                if (!class_exists('ZipArchive')) {
                    return redirect()
                        ->route('anggota.index')
                        ->with('error', 'Extension ZipArchive belum aktif. Silakan import menggunakan file CSV, atau aktifkan extension zip di php.ini lalu restart Laragon.');
                }

                $spreadsheet = IOFactory::load($path);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray(null, true, true, true);
            }

            if (count($rows) < 2) {
                return redirect()
                    ->route('anggota.index')
                    ->with('error', 'File tidak memiliki data anggota.');
            }

            $headerRow = $rows[1];
            $headerMap = [];

            foreach ($headerRow as $column => $value) {
                $header = strtoupper(trim(preg_replace('/\s+/', ' ', (string) $value)));
                $headerMap[$header] = $column;
            }

            $nimColumn      = $headerMap['NIM'] ?? 'A';
            $namaColumn     = $headerMap['NAMA'] ?? 'B';
            $kelasColumn    = $headerMap['KELAS'] ?? 'C';
            $prodiColumn    = $headerMap['PRODI'] ?? $headerMap['PROGRAM STUDI'] ?? 'D';
            $angkatanColumn = $headerMap['ANGKATAN'] ?? 'E';
            $emailColumn    = $headerMap['EMAIL'] ?? 'F';
            $noHpColumn     = $headerMap['NO HP'] ?? $headerMap['NO. HP'] ?? 'G';
            $uidColumn      = $headerMap['UID KARTU'] ?? $headerMap['UID RFID'] ?? 'H';
            $statusColumn   = $headerMap['STATUS'] ?? 'I';

            $berhasil = 0;
            $dilewati = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                if ($index === 1) {
                    continue;
                }

                $nim      = trim((string) ($row[$nimColumn] ?? ''));
                $nama     = trim((string) ($row[$namaColumn] ?? ''));
                $kelas    = trim((string) ($row[$kelasColumn] ?? ''));
                $prodi    = trim((string) ($row[$prodiColumn] ?? ''));
                $angkatan = trim((string) ($row[$angkatanColumn] ?? ''));
                $email    = trim((string) ($row[$emailColumn] ?? ''));
                $noHp     = trim((string) ($row[$noHpColumn] ?? ''));
                $uidKartu = trim((string) ($row[$uidColumn] ?? ''));
                $status   = strtoupper(trim((string) ($row[$statusColumn] ?? 'AKTIF')));

                if ($nim === '' && $nama === '' && $kelas === '' && $uidKartu === '') {
                    continue;
                }

                if ($nim === '' || $nama === '' || $kelas === '') {
                    $errors[] = "Baris {$index}: NIM, Nama, dan Kelas wajib diisi.";
                    $dilewati++;
                    continue;
                }

                if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Baris {$index}: Format email {$email} tidak valid.";
                    $dilewati++;
                    continue;
                }

                if ($email !== '' && User::where('email', $email)->exists()) {
                    $errors[] = "Baris {$index}: Email {$email} sudah terdaftar.";
                    $dilewati++;
                    continue;
                }

                if (!in_array($status, ['AKTIF', 'NONAKTIF'])) {
                    $errors[] = "Baris {$index}: Status harus AKTIF atau NONAKTIF.";
                    $dilewati++;
                    continue;
                }

                if (User::where('nim', $nim)->exists()) {
                    $errors[] = "Baris {$index}: NIM {$nim} sudah terdaftar.";
                    $dilewati++;
                    continue;
                }

                if ($uidKartu !== '' && User::where('uid_kartu', $uidKartu)->exists()) {
                    $errors[] = "Baris {$index}: UID kartu {$uidKartu} sudah terdaftar.";
                    $dilewati++;
                    continue;
                }

                if (User::where('username', $nim)->exists()) {
                    $errors[] = "Baris {$index}: Username untuk NIM {$nim} sudah digunakan.";
                    $dilewati++;
                    continue;
                }

                User::create([
                    'nim'       => $nim,
                    'nama'      => $nama,
                    'kelas'     => $kelas,
                    'prodi'     => $prodi !== '' ? $prodi : null,
                    'angkatan'  => $angkatan !== '' ? $angkatan : null,
                    'email'     => $email !== '' ? $email : null,
                    'no_hp'     => $noHp !== '' ? $noHp : null,
                    'username'  => $nim,
                    'password'  => bcrypt($nim),
                    'uid_kartu' => $uidKartu !== '' ? $uidKartu : null,
                    'role'      => 'ANGGOTA',
                    'status'    => $status,
                ]);

                $berhasil++;
            }

            $pesan = $berhasil > 0
                ? "{$berhasil} data anggota berhasil diimport."
                : 'Tidak ada data anggota yang berhasil diimport.';

            if ($dilewati > 0) {
                $pesan .= " {$dilewati} data dilewati karena tidak valid atau sudah terdaftar.";
            }

            $redirect = redirect()
                ->route('anggota.index')
                ->with($berhasil > 0 ? 'success' : 'error', $pesan);

            if (count($errors) > 0) {
                $redirect->with('import_errors', $errors);
            }

            return $redirect;
        } catch (\Throwable $e) {
            Log::error('IMPORT ANGGOTA GAGAL', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('anggota.index')
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $anggotas = User::where('role', 'ANGGOTA')
            ->orderBy('nim')
            ->get();

        $filenameBase = 'data-anggota-' . date('Y-m-d-His');

        if (!class_exists('ZipArchive')) {
            $filename = $filenameBase . '.csv';

            return response()->streamDownload(function () use ($anggotas) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

                fputcsv($file, [
                    'No', 'NIM', 'Nama', 'Kelas', 'Prodi', 'Angkatan',
                    'Email', 'No. HP', 'UID Kartu', 'Status', 'Tanggal Terdaftar'
                ]);

                foreach ($anggotas as $index => $anggota) {
                    fputcsv($file, [
                        $index + 1,
                        $anggota->nim,
                        $anggota->nama,
                        $anggota->kelas,
                        $anggota->prodi ?? '',
                        $anggota->angkatan ?? '',
                        $anggota->email ?? '',
                        $anggota->no_hp ?? '',
                        $anggota->uid_kartu ?? '',
                        $anggota->status,
                        $anggota->created_at
                            ? $anggota->created_at->format('d-m-Y H:i')
                            : '',
                    ]);
                }

                fclose($file);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data Anggota');

            $sheet->mergeCells('A1:K1');
            $sheet->setCellValue('A1', 'POLITEKNIK NEGERI SEMARANG');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle('A1')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->mergeCells('A2:K2');
            $sheet->setCellValue('A2', 'Sistem Perpustakaan RFID');
            $sheet->getStyle('A2')->getFont()->setSize(11);
            $sheet->getStyle('A2')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->mergeCells('A3:K3');
            $sheet->setCellValue('A3', 'Data Anggota Perpustakaan');
            $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
            $sheet->getStyle('A3')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->mergeCells('A4:K4');
            $sheet->setCellValue('A4', 'Diekspor: ' . now()->format('d-m-Y H:i'));
            $sheet->getStyle('A4')->getFont()->setSize(9)->setItalic(true);
            $sheet->getStyle('A4')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getRowDimension(1)->setRowHeight(28);
            $sheet->getRowDimension(2)->setRowHeight(18);
            $sheet->getRowDimension(3)->setRowHeight(20);

            $logoPath = public_path('images/logo-polines.png');

            if (is_file($logoPath)) {
                $drawing = new Drawing();
                $drawing->setName('Logo POLINES');
                $drawing->setDescription('Logo Politeknik Negeri Semarang');
                $drawing->setPath($logoPath);
                $drawing->setHeight(55);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(5);
                $drawing->setOffsetY(2);
                $drawing->setWorksheet($sheet);
            }

            $headerRow = 6;

            $sheet->fromArray(
                [['No', 'NIM', 'Nama', 'Kelas', 'Prodi', 'Angkatan', 'Email', 'No. HP', 'UID Kartu', 'Status', 'Tanggal Terdaftar']],
                null,
                'A' . $headerRow
            );

            $sheet->getStyle('A' . $headerRow . ':K' . $headerRow)
                ->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4338CA'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

            $sheet->getRowDimension($headerRow)->setRowHeight(22);

            $row = $headerRow + 1;

            foreach ($anggotas as $index => $anggota) {
                $sheet->fromArray([[
                    $index + 1,
                    $anggota->nim,
                    $anggota->nama,
                    $anggota->kelas,
                    $anggota->prodi ?? '',
                    $anggota->angkatan ?? '',
                    $anggota->email ?? '',
                    $anggota->no_hp ?? '',
                    $anggota->uid_kartu ?? '',
                    $anggota->status,
                    $anggota->created_at
                        ? $anggota->created_at->format('d-m-Y H:i')
                        : '',
                ]], null, 'A' . $row);

                if ($index % 2 === 1) {
                    $sheet->getStyle('A' . $row . ':K' . $row)
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('F5F7FF');
                }

                $row++;
            }

            $lastDataRow = $row - 1;

            if ($lastDataRow >= $headerRow) {
                $sheet->getStyle('A' . $headerRow . ':K' . $lastDataRow)
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'CBD5E1'],
                            ],
                        ],
                    ]);
            }

            $sheet->getColumnDimension('A')->setWidth(6);
            $sheet->getColumnDimension('B')->setWidth(16);
            $sheet->getColumnDimension('C')->setWidth(28);
            $sheet->getColumnDimension('D')->setWidth(14);
            $sheet->getColumnDimension('E')->setWidth(24);
            $sheet->getColumnDimension('F')->setWidth(12);
            $sheet->getColumnDimension('G')->setWidth(26);
            $sheet->getColumnDimension('H')->setWidth(18);
            $sheet->getColumnDimension('I')->setWidth(18);
            $sheet->getColumnDimension('J')->setWidth(12);
            $sheet->getColumnDimension('K')->setWidth(20);

            $filename = $filenameBase . '.xlsx';

            $writer = new Xlsx($spreadsheet);
            $writer->setPreCalculateFormulas(false);

            return response()->streamDownload(function () use ($writer) {
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }

                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]);
        } catch (\Throwable $e) {
            Log::error('EXPORT ANGGOTA GAGAL', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('anggota.index')
                ->with('error', 'Export gagal: ' . $e->getMessage());
        }
    }
}