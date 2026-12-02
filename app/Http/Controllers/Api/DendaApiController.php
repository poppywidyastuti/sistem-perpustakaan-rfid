<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;

class DendaApiController extends Controller
{
    /**
     * Mengambil seluruh informasi denda anggota
     * berdasarkan UID kartu RFID siswa.
     *
     * Denda merupakan tanggungan anggota,
     * bukan tanggungan kartu RFID buku.
     *
     * Digunakan oleh perangkat ESP32.
     */
    public function dendaAnggota($uid_kartu)
    {
        // Sinkronkan keterlambatan dan denda.
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        // Normalisasi UID kartu anggota.
        $uid = strtoupper(
            str_replace(
                [':', ' ', '-'],
                '',
                $uid_kartu
            )
        );

        // Cari anggota berdasarkan UID kartu RFID.
        $anggota = User::whereRaw(
            "REPLACE(REPLACE(REPLACE(UPPER(uid_kartu), ':', ''), ' ', ''), '-', '') = ?",
            [$uid]
        )->first();

        // Jika kartu tidak terdaftar.
        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota dengan UID RFID tersebut tidak ditemukan.',
            ], 404);
        }

        // Ambil seluruh denda anggota yang belum lunas.
        $tagihan = Peminjaman::where('id_user', $anggota->id_user)
            ->where('denda', '>', 0)
            ->where('status_denda', 'BELUM_LUNAS')
            ->get();

        // Hitung total seluruh denda.
        $totalDenda = (int) $tagihan->sum('denda');

        // Hitung jumlah transaksi yang masih memiliki tagihan.
        $jumlahTagihan = $tagihan->count();

        // Tentukan status denda anggota.
        $statusDenda = $totalDenda > 0
            ? 'BELUM_LUNAS'
            : 'LUNAS';

        return response()->json([
            'success' => true,
            'data' => [
                'uid_kartu' => $anggota->uid_kartu,
                'nama' => $anggota->nama,
                'total_denda' => $totalDenda,
                'jumlah_tagihan' => $jumlahTagihan,
                'status_denda' => $statusDenda,
            ],
        ]);
    }
}
