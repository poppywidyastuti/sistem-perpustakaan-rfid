<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\AuditLog;
use App\Models\EksemplarBuku;
use App\Exports\BukuExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

use PhpOffice\PhpSpreadsheet\IOFactory;

class BukuController extends Controller
{
    /**
     * KATALOG KOLEKSI BUKU PUBLIK (TANPA LOGIN)
     */
    public function katalogPublik(Request $request)
    {
        $keyword = trim($request->input('search', ''));
        $kategori = trim($request->input('kategori', ''));

        $query = Buku::query()
            ->where(function ($q) {
                $q->whereNull('status_buku')
                  ->orWhere('status_buku', 'AKTIF');
            })
            ->withCount('eksemplars')
            ->withCount([
                'eksemplars as eksemplar_tersedia_count' => function ($q) {
                    $q->where('status_eksemplar', 'TERSEDIA')
                      ->where('status_rfid', 'AKTIF');
                }
            ]);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_buku', 'like', "%{$keyword}%")
                  ->orWhere('judul', 'like', "%{$keyword}%")
                  ->orWhere('penulis', 'like', "%{$keyword}%")
                  ->orWhere('penerbit', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $bukus = $query
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Buku::query()
            ->whereNotNull('kategori')
            ->where('kategori', '<>', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('auth.login', compact(
            'bukus',
            'kategoris',
            'keyword',
            'kategori'
        ));
    }

    /**
     * MENAMPILKAN DATA BUKU
     */
    public function index(Request $request)
    {
        $keyword = trim($request->input('search', ''));

        $query = Buku::query()
            ->withCount('eksemplars')
            ->withCount([
                'eksemplars as eksemplar_tersedia_count' => function ($q) {
                    $q->where('status_eksemplar', 'TERSEDIA')
                      ->where('status_rfid', 'AKTIF');
                }
            ]);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_buku', 'like', "%{$keyword}%")
                  ->orWhere('judul', 'like', "%{$keyword}%")
                  ->orWhere('penulis', 'like', "%{$keyword}%")
                  ->orWhere('penerbit', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        $bukus = $query
            ->orderBy('judul')
            ->paginate(25)
            ->withQueryString();

        $totalBuku = Buku::count();

        $totalKategori = Buku::query()
            ->whereNotNull('kategori')
            ->where('kategori', '<>', '')
            ->distinct()
            ->count('kategori');

        $tahunTerbaru = Buku::whereNotNull('tahun_terbit')
            ->max('tahun_terbit');

        $totalEksemplar = EksemplarBuku::count();

        $eksemplarTersedia = EksemplarBuku::where('status_eksemplar', 'TERSEDIA')
            ->where('status_rfid', 'AKTIF')
            ->count();

        return view('buku.index', compact(
            'bukus',
            'keyword',
            'totalBuku',
            'totalKategori',
            'tahunTerbaru',
            'totalEksemplar',
            'eksemplarTersedia'
        ));
    }


    /**
     * HALAMAN TAMBAH BUKU
     */
    public function create()
    {
        return view('buku.create');
    }


    /**
     * MENYIMPAN DATA BUKU BARU
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku'     => 'required|string|max:255|unique:bukus,kode_buku',
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'penerbit'      => 'required|string|max:255',
            'tahun_terbit'  => 'required|integer|min:1900|max:' . date('Y'),
            'kategori'      => 'required|string|max:255',
            'harga_buku'    => 'required|numeric|min:1',
            'sinopsis'      => 'nullable|string',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request
                ->file('cover')
                ->store('covers', 'public');
        }

        $buku = Buku::create($validated);

        AuditLog::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menambahkan data buku',
            'modul' => 'Data Buku',
            'keterangan' => 'Menambahkan buku "' . $buku->judul .
                '" dengan kode ' . $buku->kode_buku,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }


    /**
     * MENAMPILKAN DETAIL BUKU
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }


    /**
     * HALAMAN EDIT BUKU
     */
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }


    /**
     * MEMPERBARUI DATA BUKU
     */
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kode_buku'     => 'required|string|max:255|unique:bukus,kode_buku,' . $buku->id_buku . ',id_buku',
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'penerbit'      => 'required|string|max:255',
            'tahun_terbit'  => 'required|integer|min:1900|max:' . date('Y'),
            'kategori'      => 'required|string|max:255',
            'harga_buku'    => 'required|numeric|min:1',
            'sinopsis'      => 'nullable|string',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if (
                $buku->cover &&
                Storage::disk('public')->exists($buku->cover)
            ) {
                Storage::disk('public')->delete($buku->cover);
            }

            $validated['cover'] = $request
                ->file('cover')
                ->store('covers', 'public');
        }

        $buku->update($validated);

        AuditLog::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Mengubah data buku',
            'modul' => 'Data Buku',
            'keterangan' => 'Mengubah buku "' . $buku->judul .
                '" dengan kode ' . $buku->kode_buku,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }


    /**
     * MENGHAPUS SATU DATA BUKU
     */
    public function destroy(Request $request, Buku $buku)
    {
        // Buku yang masih memiliki eksemplar tidak boleh dihapus
        if ($buku->eksemplars()->exists()) {
            return redirect()
                ->route('buku.index')
                ->with(
                    'error',
                    'Buku tidak dapat dihapus karena masih memiliki data eksemplar.'
                );
        }

        $judul = $buku->judul;
        $kode = $buku->kode_buku;
        $coverLama = $buku->cover;

        $buku->delete();

        if (
            $coverLama &&
            Storage::disk('public')->exists($coverLama)
        ) {
            Storage::disk('public')->delete($coverLama);
        }

        AuditLog::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menghapus data buku',
            'modul' => 'Data Buku',
            'keterangan' => 'Menghapus buku "' . $judul .
                '" dengan kode ' . $kode,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }


    /**
     * MENGHAPUS DATA BUKU TERPILIH
     */
    public function destroySelected(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:bukus,id_buku',
        ], [
            'ids.required' => 'Pilih minimal satu buku terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu buku terlebih dahulu.',
        ]);

        $bukus = Buku::whereIn('id_buku', $validated['ids'])->get();

        $berhasil = 0;
        $dilewati = 0;
        $judulTerhapus = [];

        foreach ($bukus as $buku) {
            // Buku yang masih memiliki eksemplar tidak boleh dihapus
            if ($buku->eksemplars()->exists()) {
                $dilewati++;
                continue;
            }

            $judulTerhapus[] = $buku->judul;
            $coverLama = $buku->cover;

            $buku->delete();

            // Hapus file cover jika ada
            if (
                $coverLama &&
                Storage::disk('public')->exists($coverLama)
            ) {
                Storage::disk('public')->delete($coverLama);
            }

            $berhasil++;
        }

        // Catat aktivitas ke Audit Log
        if ($berhasil > 0) {
            AuditLog::create([
                'id_user' => session('user_id'),
                'aktivitas' => 'Menghapus beberapa data buku',
                'modul' => 'Data Buku',
                'keterangan' => 'Menghapus ' . $berhasil . ' buku: ' .
                    implode(', ', $judulTerhapus),
                'ip_address' => $request->ip(),
            ]);
        }

        $pesan = "Berhasil menghapus {$berhasil} buku.";

        if ($dilewati > 0) {
            $pesan .= " {$dilewati} buku tidak dihapus karena masih memiliki data eksemplar.";
        }

        return redirect()
            ->route('buku.index')
            ->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }


    /**
     * IMPORT DATA BUKU DARI EXCEL
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'Format file harus XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $file = $request->file('file');

            $spreadsheet = IOFactory::load($file->getRealPath());

            $rows = $spreadsheet
                ->getActiveSheet()
                ->toArray(null, true, true, false);

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            if (count($rows) < 2) {
                return redirect()
                    ->route('buku.index')
                    ->with('error', 'File Excel tidak memiliki data buku.');
            }

            $headers = array_map(function ($header) {
                $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);

                return strtoupper(trim($header));
            }, $rows[0]);

            $requiredHeaders = [
                'KODE BUKU',
                'JUDUL',
                'PENULIS',
                'PENERBIT',
                'TAHUN TERBIT',
                'KATEGORI',
                'HARGA BUKU',
            ];

            foreach ($requiredHeaders as $header) {
                if (!in_array($header, $headers, true)) {
                    return redirect()
                        ->route('buku.index')
                        ->with(
                            'error',
                            "Kolom {$header} tidak ditemukan. Pastikan nama kolom sesuai contoh format Import Excel."
                        );
                }
            }

            if (count($headers) !== count(array_unique($headers))) {
                return redirect()
                    ->route('buku.index')
                    ->with('error', 'Terdapat nama kolom yang sama atau duplikat pada file Excel.');
            }

            $success = 0;
            $skipped = 0;
            $errors = [];
            $kodeDalamFile = [];

            foreach (array_slice($rows, 1) as $index => $row) {
                $nomorBaris = $index + 2;
                $data = [];

                foreach ($headers as $columnIndex => $header) {
                    $data[$header] = $row[$columnIndex] ?? null;
                }

                $kode = trim((string) ($data['KODE BUKU'] ?? ''));
                $judul = trim((string) ($data['JUDUL'] ?? ''));
                $penulis = trim((string) ($data['PENULIS'] ?? ''));
                $penerbit = trim((string) ($data['PENERBIT'] ?? ''));
                $tahun = trim((string) ($data['TAHUN TERBIT'] ?? ''));
                $kategori = trim((string) ($data['KATEGORI'] ?? ''));
                $hargaAsli = $data['HARGA BUKU'] ?? '';
                $sinopsis = trim((string) ($data['SINOPSIS'] ?? ''));

                if (
                    $kode === '' &&
                    $judul === '' &&
                    $penulis === '' &&
                    $penerbit === '' &&
                    $tahun === '' &&
                    $kategori === '' &&
                    trim((string) $hargaAsli) === '' &&
                    $sinopsis === ''
                ) {
                    continue;
                }

                if (
                    $kode === '' ||
                    $judul === '' ||
                    $penulis === '' ||
                    $penerbit === '' ||
                    $tahun === '' ||
                    $kategori === '' ||
                    trim((string) $hargaAsli) === ''
                ) {
                    $errors[] = "Baris {$nomorBaris}: Ada kolom wajib yang belum diisi.";
                    $skipped++;
                    continue;
                }

                if (
                    Buku::where('kode_buku', $kode)->exists() ||
                    in_array($kode, $kodeDalamFile, true)
                ) {
                    $errors[] = "Baris {$nomorBaris}: Kode buku {$kode} sudah terdaftar.";
                    $skipped++;
                    continue;
                }

                if (
                    !is_numeric($tahun) ||
                    (int) $tahun < 1900 ||
                    (int) $tahun > (int) date('Y')
                ) {
                    $errors[] = "Baris {$nomorBaris}: Tahun terbit tidak valid.";
                    $skipped++;
                    continue;
                }

                $harga = $this->parseHargaBuku($hargaAsli);

                if ($harga === null || $harga < 1) {
                    $errors[] = "Baris {$nomorBaris}: Harga buku tidak valid. Gunakan angka, misalnya 85000.";
                    $skipped++;
                    continue;
                }

                Buku::create([
                    'kode_buku' => $kode,
                    'judul' => $judul,
                    'penulis' => $penulis,
                    'penerbit' => $penerbit,
                    'tahun_terbit' => (int) $tahun,
                    'kategori' => $kategori,
                    'harga_buku' => $harga,
                    'sinopsis' => $sinopsis !== '' ? $sinopsis : null,
                ]);

                $kodeDalamFile[] = $kode;
                $success++;
            }

            if ($success > 0) {
                AuditLog::create([
                    'id_user' => session('user_id'),
                    'aktivitas' => 'Import data buku',
                    'modul' => 'Data Buku',
                    'keterangan' => "Berhasil mengimpor {$success} data buku. Dilewati: {$skipped} baris.",
                    'ip_address' => $request->ip(),
                ]);
            }

            $pesan = "Import selesai. Berhasil: {$success} buku. Dilewati: {$skipped} baris.";

            return redirect()
                ->route('buku.index')
                ->with('success', $pesan)
                ->with('import_errors', $errors);

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('buku.index')
                ->with(
                    'error',
                    'Import gagal. Periksa format file Excel atau lihat detail kesalahan pada log Laravel.'
                );
        }
    }


    /**
     * MENGUBAH FORMAT HARGA MENJADI ANGKA
     */
    private function parseHargaBuku($value): ?float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        $harga = trim((string) $value);
        $harga = preg_replace('/[^0-9,.]/', '', $harga);

        if ($harga === '') {
            return null;
        }

        $hasComma = str_contains($harga, ',');
        $hasDot = str_contains($harga, '.');

        if ($hasComma && $hasDot) {
            if (strrpos($harga, ',') > strrpos($harga, '.')) {
                $harga = str_replace('.', '', $harga);
                $harga = str_replace(',', '.', $harga);
            } else {
                $harga = str_replace(',', '', $harga);
            }

        } elseif ($hasComma) {
            $parts = explode(',', $harga);

            if (isset($parts[1]) && strlen($parts[1]) === 3) {
                $harga = str_replace(',', '', $harga);
            } else {
                $harga = str_replace(',', '.', $harga);
            }

        } elseif ($hasDot) {
            $parts = explode('.', $harga);

            if (isset($parts[1]) && strlen($parts[1]) === 3) {
                $harga = str_replace('.', '', $harga);
            }
        }

        if (!is_numeric($harga)) {
            return null;
        }

        return (float) $harga;
    }


    /**
     * EXPORT SELURUH DATA BUKU KE EXCEL
     * Menggunakan Maatwebsite Excel + class BukuExport
     */
    public function export()
    {
        return Excel::download(
            new BukuExport(),
            'data-buku-' . date('Y-m-d-His') . '.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }


    /**
     * HALAMAN KOLEKSI BUKU
     */
    public function koleksi()
    {
        $bukus = Buku::latest()->get();

        return view('buku.koleksi', compact('bukus'));
    }
}