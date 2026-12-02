<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EksemplarBukuController extends Controller
{
    public function index()
    {
        $eksemplars = EksemplarBuku::with('buku')
            ->latest()
            ->get();

        return view('eksemplar.index', compact('eksemplars'));
    }

    public function create()
    {
        $bukus = Buku::where('status_buku', 'AKTIF')
            ->orderBy('judul')
            ->get();

        return view('eksemplar.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:bukus,id_buku',
            'uid_rfid' => 'nullable|string|max:255',
            'status_rfid' => 'required|in:BELUM_TERPASANG,TERPASANG,AKTIF,PERLU_PEMERIKSAAN,RUSAK',
            'tanggal_pasang_rfid' => 'nullable|date',
            'tanggal_pemeriksaan_rfid' => 'nullable|date',
            'kondisi_rfid' => 'nullable|in:BAIK,RUSAK',
            'kondisi_buku' => 'required|in:BAIK,RUSAK_RINGAN,RUSAK_BERAT',
        ]);

        $buku = Buku::findOrFail($validated['id_buku']);

        if (strtoupper($buku->status_buku ?? 'AKTIF') !== 'AKTIF') {
            return back()
                ->withInput()
                ->withErrors([
                    'id_buku' => 'Buku ini berstatus NONAKTIF dan tidak dapat ditambahkan eksemplar baru.',
                ]);
        }

        $uidRfid = isset($validated['uid_rfid'])
            ? strtoupper(trim($validated['uid_rfid']))
            : null;

        $uidRfid = $uidRfid === '' ? null : $uidRfid;

        if (! $uidRfid && $validated['status_rfid'] !== 'BELUM_TERPASANG') {
            return back()
                ->withInput()
                ->withErrors([
                    'uid_rfid' => 'UID RFID wajib diisi jika status RFID bukan BELUM_TERPASANG.',
                ]);
        }

        if ($uidRfid && $validated['status_rfid'] === 'BELUM_TERPASANG') {
            return back()
                ->withInput()
                ->withErrors([
                    'status_rfid' => 'Pilih status RFID yang sesuai karena UID sudah diisi.',
                ]);
        }

        if ($uidRfid && EksemplarBuku::where('uid_rfid', $uidRfid)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid_rfid' => 'UID RFID sudah digunakan eksemplar lain.',
                ]);
        }

        try {
            $eksemplar = DB::transaction(function () use ($validated, $uidRfid) {
                Buku::where('id_buku', $validated['id_buku'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $nomorTerakhir = EksemplarBuku::where('id_buku', $validated['id_buku'])
                    ->lockForUpdate()
                    ->get()
                    ->map(function ($item) {
                        return ctype_digit((string) $item->no_eksemplar)
                            ? (int) $item->no_eksemplar
                            : 0;
                    })
                    ->max() ?? 0;

                $nomorBaru = str_pad(
                    $nomorTerakhir + 1,
                    2,
                    '0',
                    STR_PAD_LEFT
                );

                while (
                    EksemplarBuku::where('id_buku', $validated['id_buku'])
                        ->where('no_eksemplar', $nomorBaru)
                        ->exists()
                ) {
                    $nomorTerakhir++;
                    $nomorBaru = str_pad(
                        $nomorTerakhir + 1,
                        2,
                        '0',
                        STR_PAD_LEFT
                    );
                }

                $statusRfid = $validated['status_rfid'];
                $tanggalPasang = $validated['tanggal_pasang_rfid'] ?? null;

                if (
                    in_array($statusRfid, [
                        'TERPASANG',
                        'AKTIF',
                        'PERLU_PEMERIKSAAN',
                        'RUSAK',
                    ], true) && ! $tanggalPasang
                ) {
                    $tanggalPasang = now();
                }

                return EksemplarBuku::create([
                    'id_buku' => $validated['id_buku'],
                    'no_eksemplar' => $nomorBaru,
                    'uid_rfid' => $uidRfid,
                    'status_rfid' => $statusRfid,
                    'tanggal_pasang_rfid' => $tanggalPasang,
                    'tanggal_pemeriksaan_rfid' => $validated['tanggal_pemeriksaan_rfid'] ?? null,
                    'kondisi_rfid' => $uidRfid
                        ? ($validated['kondisi_rfid'] ?? 'BAIK')
                        : null,
                    'status_eksemplar' => 'TERSEDIA',
                    'kondisi_buku' => $validated['kondisi_buku'],
                ]);
            });
        } catch (QueryException $e) {
            Log::error('Gagal menambahkan eksemplar', [
                'id_buku' => $validated['id_buku'],
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Eksemplar gagal ditambahkan. Periksa log Laravel.');
        }

        return redirect()
            ->route('eksemplar.index')
            ->with(
                'success',
                'Eksemplar nomor ' . $eksemplar->no_eksemplar .
                ' berhasil ditambahkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PASANG RFID
    |--------------------------------------------------------------------------
    */
    public function pasangRfid(Request $request, EksemplarBuku $eksemplar)
    {
        $request->merge([
            'uid_rfid' => strtoupper(trim((string) $request->uid_rfid)),
        ]);

        $validated = $request->validate([
            'uid_rfid' => 'required|string|max:255|unique:eksemplar_bukus,uid_rfid',
        ], [
            'uid_rfid.required' => 'UID RFID wajib diisi.',
            'uid_rfid.unique' => 'UID RFID sudah digunakan eksemplar lain.',
        ]);

        if (! empty($eksemplar->uid_rfid)) {
            return back()->with('error', 'Eksemplar ini sudah memiliki RFID. Gunakan Ganti RFID jika ingin mengganti.');
        }

        $eksemplar->update([
            'uid_rfid' => $validated['uid_rfid'],
            'status_rfid' => 'AKTIF',
            'tanggal_pasang_rfid' => now(),
            'kondisi_rfid' => 'BAIK',
        ]);

        return redirect()
            ->route('eksemplar.index')
            ->with('success', 'RFID berhasil dipasang dan berstatus AKTIF.');
    }

    /*
    |--------------------------------------------------------------------------
    | TES RFID
    |--------------------------------------------------------------------------
    */
    public function tesRfid(Request $request, EksemplarBuku $eksemplar)
    {
        $validated = $request->validate([
            'hasil_tes' => 'required|in:BERHASIL,GAGAL',
        ]);

        if (empty($eksemplar->uid_rfid)) {
            return back()->with('error', 'Eksemplar ini belum memiliki UID RFID.');
        }

        if ($validated['hasil_tes'] === 'BERHASIL') {
            $eksemplar->update([
                'status_rfid' => 'AKTIF',
                'tanggal_pemeriksaan_rfid' => now(),
                'kondisi_rfid' => 'BAIK',
            ]);

            return redirect()
                ->route('eksemplar.index')
                ->with('success', 'Tes RFID berhasil. Status diubah menjadi AKTIF.');
        }

        $eksemplar->update([
            'status_rfid' => 'PERLU_PEMERIKSAAN',
            'tanggal_pemeriksaan_rfid' => now(),
        ]);

        return redirect()
            ->route('eksemplar.index')
            ->with('success', 'Tes RFID gagal. Status diubah menjadi PERLU_PEMERIKSAAN.');
    }

    /*
    |--------------------------------------------------------------------------
    | GANTI RFID
    |--------------------------------------------------------------------------
    */
    public function gantiRfid(Request $request, EksemplarBuku $eksemplar)
    {
        $request->merge([
            'uid_rfid' => strtoupper(trim((string) $request->uid_rfid)),
        ]);

        $validated = $request->validate([
            'uid_rfid' => 'required|string|max:255|unique:eksemplar_bukus,uid_rfid,' . $eksemplar->id_eksemplar . ',id_eksemplar',
        ], [
            'uid_rfid.required' => 'UID RFID baru wajib diisi.',
            'uid_rfid.unique' => 'UID RFID sudah digunakan eksemplar lain.',
        ]);

        $eksemplar->update([
            'uid_rfid' => $validated['uid_rfid'],
            'status_rfid' => 'AKTIF',
            'tanggal_pasang_rfid' => now(),
            'tanggal_pemeriksaan_rfid' => now(),
            'kondisi_rfid' => 'BAIK',
        ]);

        return redirect()
            ->route('eksemplar.index')
            ->with('success', 'RFID berhasil diganti. Status kembali AKTIF.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS / NONAKTIFKAN EKSEMPLAR
    |--------------------------------------------------------------------------
    */
    public function destroy(int|string $eksemplar)
    {
        $data = EksemplarBuku::where('id_eksemplar', $eksemplar)->first();

        if (! $data) {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Data eksemplar tidak ditemukan.');
        }

        if ($data->status_eksemplar === 'DIPINJAM') {
            return redirect()
                ->route('eksemplar.index')
                ->with(
                    'error',
                    'Eksemplar yang sedang dipinjam tidak dapat dihapus atau dinonaktifkan.'
                );
        }

        $memilikiRiwayat = $data->peminjamans()->exists() || $data->laporanBukus()->exists();

        if ($memilikiRiwayat) {
            try {
                $data->status_eksemplar = 'NONAKTIF';
                $data->save();

                return redirect()
                    ->route('eksemplar.index')
                    ->with(
                        'success',
                        'Eksemplar berhasil dinonaktifkan. Riwayat transaksi/laporan tetap tersimpan.'
                    );
            } catch (QueryException $e) {
                Log::error('Gagal menonaktifkan eksemplar buku', [
                    'id_eksemplar' => $eksemplar,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('eksemplar.index')
                    ->with(
                        'error',
                        'Eksemplar gagal dinonaktifkan. Periksa storage/logs/laravel.log.'
                    );
            }
        }

        try {
            $data->delete();

            return redirect()
                ->route('eksemplar.index')
                ->with('success', 'Data eksemplar buku berhasil dihapus.');
        } catch (QueryException $e) {
            Log::error('Gagal menghapus eksemplar buku', [
                'id_eksemplar' => $eksemplar,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('eksemplar.index')
                ->with(
                    'error',
                    'Data eksemplar gagal dihapus karena masih terkait dengan data lain. Periksa storage/logs/laravel.log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN KEMBALI EKSEMPLAR
    |--------------------------------------------------------------------------
    */
    public function aktifkan(int|string $eksemplar)
    {
        $data = EksemplarBuku::with('buku')
            ->where('id_eksemplar', $eksemplar)
            ->first();

        if (! $data) {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Data eksemplar tidak ditemukan.');
        }

        if (! in_array($data->status_eksemplar, ['NONAKTIF', 'RUSAK', 'HILANG'], true)) {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar ini sudah dalam status aktif.');
        }

        if ($data->buku && strtoupper($data->buku->status_buku ?? 'AKTIF') !== 'AKTIF') {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Buku induk berstatus NONAKTIF. Aktifkan buku terlebih dahulu sebelum mengaktifkan eksemplar.');
        }

        $masihAdaLaporanAktif = $data->laporanBukus()
            ->whereIn('jenis_laporan', ['HILANG', 'RUSAK'])
            ->where('status_penanganan', '!=', 'selesai')
            ->exists();

        if ($masihAdaLaporanAktif) {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar masih memiliki laporan hilang/rusak yang belum selesai ditangani.');
        }

        try {
            $data->status_eksemplar = 'TERSEDIA';
            $data->save();

            return redirect()
                ->route('eksemplar.index')
                ->with('success', 'Eksemplar berhasil diaktifkan kembali.');
        } catch (QueryException $e) {
            Log::error('Gagal mengaktifkan kembali eksemplar buku', [
                'id_eksemplar' => $eksemplar,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar gagal diaktifkan kembali. Periksa storage/logs/laravel.log.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN EKSEMPLAR
    |--------------------------------------------------------------------------
    */
    public function nonaktifkan(int|string $eksemplar)
    {
        $data = EksemplarBuku::where('id_eksemplar', $eksemplar)->first();

        if (! $data) {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Data eksemplar tidak ditemukan.');
        }

        if ($data->status_eksemplar === 'DIPINJAM') {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar yang sedang dipinjam tidak dapat dinonaktifkan.');
        }

        if ($data->status_eksemplar === 'NONAKTIF') {
            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar sudah berstatus NONAKTIF.');
        }

        try {
            $data->status_eksemplar = 'NONAKTIF';
            $data->save();

            return redirect()
                ->route('eksemplar.index')
                ->with('success', 'Eksemplar berhasil dinonaktifkan.');
        } catch (QueryException $e) {
            Log::error('Gagal menonaktifkan eksemplar buku', [
                'id_eksemplar' => $eksemplar,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('eksemplar.index')
                ->with('error', 'Eksemplar gagal dinonaktifkan. Periksa storage/logs/laravel.log.');
        }
    }
}