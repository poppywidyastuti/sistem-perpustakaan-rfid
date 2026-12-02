<?php

namespace App\Http\Controllers;

use App\Models\EksemplarBuku;
use App\Models\LaporanBuku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanBukuController extends Controller
{
    public function index()
    {
        $laporanBukus = LaporanBuku::with([
            'eksemplarBuku.buku',
            'peminjaman',
        ])->latest()->paginate(10);

        return view('laporan-buku.index', compact('laporanBukus'));
    }

    public function create()
    {
        $eksemplarBukus = EksemplarBuku::with('buku')->get();

        $peminjamans = Peminjaman::with('user', 'eksemplar.buku')
            ->latest()
            ->get();

        return view('laporan-buku.create', compact(
            'eksemplarBukus',
            'peminjamans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_eksemplar' => 'required|exists:eksemplar_bukus,id_eksemplar',
            'id_peminjaman' => [
                'nullable',
                'exists:peminjamen,id_peminjaman',
                function ($attribute, $value, $fail) use ($request) {
                    if (! $value) {
                        return;
                    }

                    $sesuai = Peminjaman::where('id_peminjaman', $value)
                        ->where('id_eksemplar', $request->id_eksemplar)
                        ->exists();

                    if (! $sesuai) {
                        $fail('Transaksi peminjaman tidak sesuai dengan eksemplar buku.');
                    }
                },
            ],
            'jenis_laporan' => [
                'required',
                Rule::in(['HILANG', 'RUSAK']),
            ],
            'kondisi_buku' => [
                'required',
                Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang']),
            ],
            'tanggal_laporan' => 'required|date',
            'kronologi' => 'required|string|max:5000',
            'foto_dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $eksemplar = EksemplarBuku::with('buku')
            ->findOrFail($validated['id_eksemplar']);

        $kondisi = strtolower($validated['kondisi_buku']);

        $wajibGanti = in_array($kondisi, [
            'hilang',
            'rusak_berat',
        ]);

        $hargaPenggantian = null;
        $alasanHarga = null;
        $statusPembayaran = 'BELUM_DITETAPKAN';

        if ($wajibGanti) {
            $hargaPenggantian = $eksemplar->buku->harga_buku ?? null;

            if ($hargaPenggantian === null || $hargaPenggantian <= 0) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'id_eksemplar' => 'Harga buku belum diisi. Isi harga buku pada data katalog terlebih dahulu.',
                    ]);
            }

            $alasanHarga = 'Harga penggantian diambil dari harga buku pada katalog saat laporan dibuat.';
            $statusPembayaran = 'BELUM_LUNAS';
        }

        $validated['tingkat_kerusakan'] = match ($kondisi) {
            'rusak_ringan' => 'RINGAN',
            'rusak_berat' => 'BERAT',
            'hilang' => 'HILANG',
            default => null,
        };

        $validated['harga_penggantian'] = $hargaPenggantian;
        $validated['alasan_harga'] = $alasanHarga;
        $validated['status_pembayaran'] = $statusPembayaran;
        $validated['sumber_laporan'] = 'ADMIN';
        $validated['status_penanganan'] = 'dilaporkan';

        if ($request->hasFile('foto_dokumentasi')) {
            $validated['foto_dokumentasi'] = $request
                ->file('foto_dokumentasi')
                ->store('laporan-buku', 'public');
        }

        DB::transaction(function () use ($validated) {
            LaporanBuku::create([
                'id_eksemplar' => $validated['id_eksemplar'],
                'id_peminjaman' => $validated['id_peminjaman'] ?? null,
                'jenis_laporan' => $validated['jenis_laporan'],
                'kondisi_buku' => $validated['kondisi_buku'],
                'tingkat_kerusakan' => $validated['tingkat_kerusakan'],
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'kronologi' => $validated['kronologi'],
                'foto_dokumentasi' => $validated['foto_dokumentasi'] ?? null,
                'harga_penggantian' => $validated['harga_penggantian'],
                'alasan_harga' => $validated['alasan_harga'],
                'status_pembayaran' => $validated['status_pembayaran'],
                'sumber_laporan' => $validated['sumber_laporan'],
                'status_penanganan' => $validated['status_penanganan'],
            ]);

            // Nonaktifkan eksemplar + buku terkait
            $eksemplar = EksemplarBuku::with('buku')->find($validated['id_eksemplar']);

            if ($eksemplar) {
                $jenis = strtoupper($validated['jenis_laporan'] ?? '');

                // Update status eksemplar sesuai jenis laporan
                $eksemplar->update([
                    'status_eksemplar' => $jenis === 'HILANG' ? 'HILANG' : 'RUSAK',
                ]);

                // Nonaktifkan buku di Data Buku
                if ($eksemplar->buku) {
                    $eksemplar->buku->update([
                        'status_buku' => 'NONAKTIF',
                    ]);
                }
            }
        });

        return redirect()
            ->route('laporan-buku.index')
            ->with('success', 'Laporan berhasil disimpan. Eksemplar dan buku terkait telah dinonaktifkan.');
    }

    public function show(LaporanBuku $laporanBuku)
    {
        $laporanBuku->load([
            'eksemplarBuku.buku',
            'peminjaman',
            'pembayaranPenggantian',
        ]);

        return view('laporan-buku.show', compact('laporanBuku'));
    }

    public function edit(LaporanBuku $laporanBuku)
    {
        $eksemplarBukus = EksemplarBuku::with('buku')->get();

        return view('laporan-buku.edit', compact(
            'laporanBuku',
            'eksemplarBukus'
        ));
    }

    public function update(Request $request, LaporanBuku $laporanBuku)
    {
        $validated = $request->validate([
            'id_eksemplar' => 'required|exists:eksemplar_bukus,id_eksemplar',
            'jenis_laporan' => [
                'required',
                Rule::in(['HILANG', 'RUSAK']),
            ],
            'kondisi_buku' => [
                'required',
                Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang']),
            ],
            'tanggal_laporan' => 'required|date',
            'kronologi' => 'required|string|max:5000',
            'foto_dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_penanganan' => [
                'required',
                Rule::in(['dilaporkan', 'diverifikasi', 'selesai']),
            ],
            'catatan_penanganan' => 'nullable|string|max:5000',
        ]);

        $eksemplar = EksemplarBuku::with('buku')
            ->findOrFail($validated['id_eksemplar']);

        $kondisi = strtolower($validated['kondisi_buku']);

        $validated['tingkat_kerusakan'] = match ($kondisi) {
            'rusak_ringan' => 'RINGAN',
            'rusak_berat' => 'BERAT',
            'hilang' => 'HILANG',
            default => null,
        };

        if (in_array($kondisi, ['hilang', 'rusak_berat'])) {
            if (
                $laporanBuku->kondisi_buku !== $validated['kondisi_buku'] ||
                $laporanBuku->harga_penggantian === null
            ) {
                $hargaBuku = $eksemplar->buku->harga_buku ?? null;

                if ($hargaBuku === null || $hargaBuku <= 0) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'id_eksemplar' => 'Harga buku belum diisi. Isi harga buku pada data katalog terlebih dahulu.',
                        ]);
                }

                $validated['harga_penggantian'] = $hargaBuku;
                $validated['alasan_harga'] = 'Harga penggantian diambil dari harga buku pada katalog saat laporan diperbarui.';
                $validated['status_pembayaran'] = 'BELUM_LUNAS';
            }
        } else {
            $validated['harga_penggantian'] = null;
            $validated['alasan_harga'] = null;
            $validated['status_pembayaran'] = 'BELUM_DITETAPKAN';
        }

        if ($request->hasFile('foto_dokumentasi')) {
            if ($laporanBuku->foto_dokumentasi) {
                Storage::disk('public')->delete($laporanBuku->foto_dokumentasi);
            }

            $validated['foto_dokumentasi'] = $request
                ->file('foto_dokumentasi')
                ->store('laporan-buku', 'public');
        }

        $idEksemplarLama = (int) $laporanBuku->id_eksemplar;

        DB::transaction(function () use ($laporanBuku, $validated, $idEksemplarLama) {
            $laporanBuku->update($validated);

            if ($idEksemplarLama !== (int) $laporanBuku->id_eksemplar) {
                $this->sinkronisasiStatusEksemplar($idEksemplarLama);
            }

            $eksemplar = EksemplarBuku::with('buku')->find($validated['id_eksemplar']);

            if ($eksemplar) {
                $jenis = strtoupper($validated['jenis_laporan'] ?? '');

                if (in_array($jenis, ['HILANG', 'RUSAK'])) {
                    $eksemplar->update([
                        'status_eksemplar' => $jenis === 'HILANG' ? 'HILANG' : 'RUSAK',
                    ]);

                    if ($eksemplar->buku) {
                        $eksemplar->buku->update([
                            'status_buku' => 'NONAKTIF',
                        ]);
                    }
                } else {
                    $this->sinkronisasiStatusEksemplar((int) $validated['id_eksemplar']);
                }
            }
        });

        return redirect()
            ->route('laporan-buku.index')
            ->with('success', 'Laporan diperbarui. Status eksemplar dan buku telah disesuaikan.');
    }

    public function destroy(LaporanBuku $laporanBuku)
    {
        $idEksemplar = (int) $laporanBuku->id_eksemplar;
        $fotoPath = $laporanBuku->foto_dokumentasi;

        DB::transaction(function () use ($laporanBuku, $idEksemplar) {
            $laporanBuku->delete();

            $this->sinkronisasiStatusEksemplar($idEksemplar);
        });

        if ($fotoPath) {
            Storage::disk('public')->delete($fotoPath);
        }

        return redirect()
            ->route('laporan-buku.index')
            ->with('success', 'Laporan buku berhasil dihapus dan status buku telah diperbarui.');
    }

    private function sinkronisasiStatusEksemplar(int $idEksemplar): void
    {
        $eksemplar = EksemplarBuku::with('buku')->find($idEksemplar);

        if (! $eksemplar) {
            return;
        }

        // 1. Laporan kehilangan menjadi prioritas utama.
        $laporanHilang = $eksemplar->laporanBukus()
            ->where(function ($q) {
                $q->where('kondisi_buku', 'hilang')
                    ->orWhere('jenis_laporan', 'HILANG');
            })
            ->exists();

        if ($laporanHilang) {
            $eksemplar->update([
                'status_eksemplar' => 'HILANG',
            ]);

            if ($eksemplar->buku) {
                $eksemplar->buku->update(['status_buku' => 'NONAKTIF']);
            }

            return;
        }

        // 2. Kerusakan atau laporan RUSAK aktif.
        $laporanRusak = $eksemplar->laporanBukus()
            ->where(function ($q) {
                $q->whereIn('kondisi_buku', ['rusak_berat', 'rusak_ringan'])
                    ->orWhere('jenis_laporan', 'RUSAK');
            })
            ->exists();

        if ($laporanRusak) {
            $eksemplar->update([
                'status_eksemplar' => 'RUSAK',
            ]);

            if ($eksemplar->buku) {
                $eksemplar->buku->update(['status_buku' => 'NONAKTIF']);
            }

            return;
        }

        // 3. Jika tidak ada laporan aktif, periksa peminjaman.
        $masihDipinjam = $eksemplar->peminjamans()
            ->whereNull('tanggal_kembali')
            ->whereIn('status_peminjaman', ['DIPINJAM', 'TERLAMBAT'])
            ->exists();

        $eksemplar->update([
            'status_eksemplar' => $masihDipinjam ? 'DIPINJAM' : 'TERSEDIA',
        ]);

        // 4. Aktifkan kembali buku induk jika tidak ada laporan hilang/rusak di eksemplar lainnya.
        if ($eksemplar->buku) {
            $masihAdaMasalah = EksemplarBuku::where('id_buku', $eksemplar->id_buku)
                ->whereIn('status_eksemplar', ['HILANG', 'RUSAK'])
                ->exists();

            if (! $masihAdaMasalah && $eksemplar->buku->status_buku === 'NONAKTIF') {
                $eksemplar->buku->update(['status_buku' => 'AKTIF']);
            }
        }
    }
}