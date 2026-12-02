<?php

namespace App\Http\Controllers;

use App\Models\LaporanBuku;
use App\Models\PembayaranPenggantianBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranPenggantianBukuController extends Controller
{
    /**
     * Simpan pembayaran penggantian buku.
     */
    public function store(Request $request, LaporanBuku $laporanBuku)
    {
        // Hanya laporan kehilangan atau kerusakan berat
        // yang memiliki tagihan penggantian.
        if (
            !in_array($laporanBuku->kondisi_buku, ['hilang', 'rusak_berat']) ||
            $laporanBuku->harga_penggantian === null
        ) {
            return back()->with('error', 'Laporan ini tidak memiliki tagihan penggantian.');
        }

        if ($laporanBuku->status_pembayaran === 'LUNAS') {
            return back()->with('error', 'Tagihan penggantian sudah lunas.');
        }

        $validated = $request->validate([
            'jumlah_bayar' => [
                'required',
                'numeric',
                'min:1',
                'max:' . $laporanBuku->harga_penggantian,
            ],
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => [
                'required',
                Rule::in(['TUNAI', 'TRANSFER']),
            ],
            'nomor_transaksi' => 'nullable|string|max:255',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'catatan' => 'nullable|string|max:2000',
        ]);

        // Tahap awal: pembayaran harus lunas sekaligus,
        // belum mendukung cicilan.
        if ((float) $validated['jumlah_bayar'] < (float) $laporanBuku->harga_penggantian) {
            return back()
                ->withInput()
                ->with('error', 'Pembayaran harus sesuai dengan nominal penggantian buku.');
        }

        DB::transaction(function () use ($request, $validated, $laporanBuku) {

            $buktiPath = null;

            if ($request->hasFile('bukti_pembayaran')) {
                $buktiPath = $request->file('bukti_pembayaran')
                    ->store('pembayaran-penggantian', 'public');
            }

            PembayaranPenggantianBuku::create([
                'id_laporan_buku' => $laporanBuku->id,
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nomor_transaksi' => $validated['nomor_transaksi'] ?? null,
                'bukti_pembayaran' => $buktiPath,
                'id_admin' => Auth::id(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $laporanBuku->update([
                'status_pembayaran' => 'LUNAS',
            ]);
        });

        return redirect()
            ->route('laporan-buku.show', $laporanBuku->id)
            ->with('success', 'Pembayaran penggantian buku berhasil dicatat.');
    }
}