<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EksemplarBuku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\RfidDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RfidController extends Controller
{
    /**
     * Menyamakan format UID kartu atau buku.
     */
    private function normalisasiUid(?string $uid): string
    {
        return strtoupper(str_replace(
            [':', ' ', '-'],
            '',
            trim($uid ?? '')
        ));
    }

    /**
     * Mencari anggota berdasarkan UID RFID.
     */
    private function cariAnggotaByUid(?string $uid): ?User
    {
        $uidNormal = $this->normalisasiUid($uid);

        if ($uidNormal === '') {
            return null;
        }

        return User::whereNotNull('uid_kartu')
            ->get()
            ->first(fn ($user) =>
                $this->normalisasiUid($user->uid_kartu) === $uidNormal
            );
    }

    /**
     * Mencari eksemplar buku berdasarkan UID RFID.
     */
    private function cariEksemplarByUid(?string $uid): ?EksemplarBuku
    {
        $uidNormal = $this->normalisasiUid($uid);

        if ($uidNormal === '') {
            return null;
        }

        return EksemplarBuku::with('buku')
            ->whereNotNull('uid_rfid')
            ->get()
            ->first(fn ($item) =>
                $this->normalisasiUid($item->uid_rfid) === $uidNormal
            );
    }

    /**
     * Mengambil peminjaman aktif untuk satu eksemplar.
     */
    private function cariPeminjamanAktif(
        int $idEksemplar
    ): ?Peminjaman {
        return Peminjaman::with('user')
            ->where('id_eksemplar', $idEksemplar)
            ->whereIn('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
            ])
            ->latest('id_peminjaman')
            ->first();
    }

    /**
     * Mengambil transaksi peminjaman terakhir untuk satu eksemplar.
     */
    private function cariPeminjamanTerakhir(
        int $idEksemplar
    ): ?Peminjaman {
        return Peminjaman::with('user')
            ->where('id_eksemplar', $idEksemplar)
            ->latest('id_peminjaman')
            ->first();
    }

    /**
     * Mengidentifikasi UID:
     * anggota, buku, atau tidak terdaftar.
     */
    private function identifikasiUid(?string $uid): array
    {
        $uidNormal = $this->normalisasiUid($uid);

        $anggota = $this->cariAnggotaByUid($uidNormal);

        if ($anggota) {
            return [
                'uid' => $uidNormal,
                'tipe' => 'ANGGOTA',
                'nama' => $anggota->nama ?? '-',
                'status' => $anggota->status === 'AKTIF'
                    ? 'TERDAFTAR'
                    : 'ANGGOTA_TIDAK_AKTIF',
            ];
        }

        $eksemplar = $this->cariEksemplarByUid($uidNormal);

        if ($eksemplar) {
            return [
                'uid' => $uidNormal,
                'tipe' => 'BUKU',
                'nama' => $eksemplar->buku?->judul ?? 'Tanpa judul',
                'status' => $eksemplar->status_rfid === 'AKTIF'
                    && $eksemplar->kondisi_rfid !== 'RUSAK'
                    ? 'TERDAFTAR'
                    : 'RFID_TIDAK_AKTIF',
            ];
        }

        return [
            'uid' => $uidNormal,
            'tipe' => 'TIDAK_DIKETAHUI',
            'nama' => null,
            'status' => 'BELUM_TERDAFTAR',
        ];
    }

    /**
     * Mengirim daftar buku aktif ke ESP32.
     *
     * Data tambahan:
     * - nama_peminjam_aktif
     * - status_peminjaman
     * - denda_terakhir
     * - status_denda_terakhir
     * - id_peminjaman_terakhir
     */
    public function daftarBuku()
    {
        $buku = EksemplarBuku::with('buku')
            ->whereNotNull('uid_rfid')
            ->where('uid_rfid', '!=', '')
            ->where('status_rfid', 'AKTIF')
            ->where(function ($query) {
                $query->whereNull('kondisi_rfid')
                    ->orWhere('kondisi_rfid', '!=', 'RUSAK');
            })
            ->get()
            ->map(function ($item) {

                $peminjamanAktif = $this->cariPeminjamanAktif(
                    $item->id_eksemplar
                );

                $peminjamanTerakhir = $this->cariPeminjamanTerakhir(
                    $item->id_eksemplar
                );

                return [
                    'uid_rfid' => $this->normalisasiUid(
                        $item->uid_rfid
                    ),

                    'judul' => $item->buku?->judul ?? 'Tanpa judul',

                    'kode_buku' => $item->buku?->kode_buku,

                    'status_eksemplar' => $item->status_eksemplar,

                    // Informasi peminjam yang sedang memegang buku.
                    'nama_peminjam_aktif' =>
                        $peminjamanAktif?->user?->nama,

                    'status_peminjaman' =>
                        $peminjamanAktif?->status_peminjaman,

                    'id_peminjaman_aktif' =>
                        $peminjamanAktif?->id_peminjaman,

                    // Informasi denda dari transaksi terakhir.
                    'id_peminjaman_terakhir' =>
                        $peminjamanTerakhir?->id_peminjaman,

                    'nama_peminjam_terakhir' =>
                        $peminjamanTerakhir?->user?->nama,

                    'denda_terakhir' =>
                        (int) ($peminjamanTerakhir?->denda ?? 0),

                    'status_denda_terakhir' =>
                        $peminjamanTerakhir?->status_denda ?? 'BELUM_ADA',
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'jumlah' => $buku->count(),
            'data' => $buku,
        ]);
    }

    /**
     * Mengirim daftar anggota aktif ke ESP32.
     */
    public function daftarAnggota()
    {
        $anggota = User::where('role', 'ANGGOTA')
            ->where('status', 'AKTIF')
            ->whereNotNull('uid_kartu')
            ->where('uid_kartu', '!=', '')
            ->get()
            ->map(function ($item) {
                return [
                    'id_user' => $item->id_user,
                    'nim' => $item->nim ?? '',
                    'nama' => $item->nama ?? '',
                    'uid_kartu' => $this->normalisasiUid(
                        $item->uid_kartu
                    ),
                    'kelas' => $item->kelas ?? '',
                    'status_anggota' => $item->status,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'jumlah' => $anggota->count(),
            'data' => $anggota,
        ]);
    }

    /**
     * Memproses transaksi peminjaman atau pengembalian.
     */
    public function transaksi(Request $request)
    {
        $data = $request->validate([
            'aksi' => 'required|in:PINJAM,KEMBALI',
            'uid_kartu' => 'required|string|max:100',
            'uid_rfid' => 'required|string|max:100',
        ]);

        $anggota = $this->cariAnggotaByUid($data['uid_kartu']);

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu anggota tidak terdaftar.',
            ], 404);
        }

        if (
            $anggota->role !== 'ANGGOTA' ||
            $anggota->status !== 'AKTIF'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Akun anggota tidak aktif atau bukan anggota.',
            ], 403);
        }

        $eksemplar = $this->cariEksemplarByUid($data['uid_rfid']);

        if (!$eksemplar) {
            return response()->json([
                'success' => false,
                'message' => 'UID buku tidak terdaftar.',
            ], 404);
        }

        if (
            $eksemplar->status_rfid !== 'AKTIF' ||
            $eksemplar->kondisi_rfid === 'RUSAK'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'RFID buku tidak aktif atau rusak.',
            ], 422);
        }

        if ($data['aksi'] === 'PINJAM') {
            return $this->pinjam($anggota, $eksemplar);
        }

        return $this->kembali($anggota, $eksemplar);
    }

    /**
     * Menyimpan informasi transaksi terakhir
     * pada perangkat RFID.
     */
    private function simpanTransaksiTerakhir(
        User $anggota,
        EksemplarBuku $eksemplar,
        string $jenis
    ): void {
        $device = RfidDevice::firstOrCreate(
            ['device_code' => 'RFID-01'],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        $device->update([
            'last_transaction_type' => $jenis,
            'last_transaction_status' => 'BERHASIL',
            'last_transaction_member' => $anggota->nama ?? '-',
            'last_transaction_book' => $eksemplar->buku?->judul ?? '-',
            'last_transaction_at' => now(),
        ]);
    }

    /**
     * Memproses peminjaman buku.
     */
    private function pinjam(User $anggota, EksemplarBuku $eksemplar)
    {
        if ($eksemplar->status_eksemplar !== 'TERSEDIA') {
            $peminjamanAktif = $this->cariPeminjamanAktif(
                $eksemplar->id_eksemplar
            );

            return response()->json([
                'success' => false,
                'message' => 'Buku sedang dipinjam atau tidak tersedia.',
                'data' => [
                    'nama_peminjam_aktif' =>
                        $peminjamanAktif?->user?->nama,

                    'status_peminjaman' =>
                        $peminjamanAktif?->status_peminjaman,

                    'judul_buku' =>
                        $eksemplar->buku?->judul,
                ],
            ], 422);
        }

        if ($eksemplar->kondisi_buku === 'RUSAK_BERAT') {
            return response()->json([
                'success' => false,
                'message' => 'Buku rusak berat dan tidak dapat dipinjam.',
            ], 422);
        }

        $jumlahAktif = Peminjaman::where(
            'id_user',
            $anggota->id_user
        )
            ->whereIn('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
            ])
            ->count();

        if ($jumlahAktif >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Batas maksimal peminjaman adalah 3 buku.',
            ], 422);
        }

        $peminjaman = DB::transaction(function () use (
            $anggota,
            $eksemplar
        ) {
            $buku = EksemplarBuku::where(
                'id_eksemplar',
                $eksemplar->id_eksemplar
            )->lockForUpdate()->firstOrFail();

            if ($buku->status_eksemplar !== 'TERSEDIA') {
                throw new \RuntimeException(
                    'Buku sudah tidak tersedia.'
                );
            }

            $hariIni = now()->toDateString();

            $peminjaman = Peminjaman::create([
                'id_user' => $anggota->id_user,
                'id_eksemplar' => $buku->id_eksemplar,
                'tanggal_pinjam' => $hariIni,
                'tanggal_jatuh_tempo' => now()
                    ->addDays(3)
                    ->toDateString(),
                'status_peminjaman' => 'DIPINJAM',
                'hari_terlambat' => 0,
                'denda' => 0,
                'status_denda' => 'BELUM_ADA',
                'metode_identifikasi' => 'RFID',
            ]);

            $buku->update([
                'status_eksemplar' => 'DIPINJAM',
            ]);

            AuditLog::create([
                'id_user' => $anggota->id_user,
                'aktivitas' => 'Peminjaman buku melalui RFID',
                'modul' => 'Peminjaman',
                'keterangan' => 'ID peminjaman: '
                    . $peminjaman->id_peminjaman
                    . ', buku: '
                    . ($eksemplar->buku?->judul ?? '-'),
            ]);

            return $peminjaman;
        });

        $this->simpanTransaksiTerakhir(
            $anggota,
            $eksemplar,
            'PINJAM'
        );

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil.',
            'data' => [
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'nama_peminjam' => $anggota->nama,
                'judul_buku' => $eksemplar->buku?->judul,
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_jatuh_tempo' =>
                    $peminjaman->tanggal_jatuh_tempo,
                'status_peminjaman' =>
                    $peminjaman->status_peminjaman,
            ],
        ]);
    }

    /**
     * Memproses pengembalian buku.
     */
    private function kembali(User $anggota, EksemplarBuku $eksemplar)
    {
        /*
         * Cari peminjaman aktif milik anggota yang sedang scan.
         */
        $peminjaman = Peminjaman::where(
            'id_user',
            $anggota->id_user
        )
            ->where('id_eksemplar', $eksemplar->id_eksemplar)
            ->whereIn('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
            ])
            ->first();

        /*
         * Jika anggota yang scan bukan peminjam buku,
         * cari siapa peminjam yang tercatat di database.
         */
        if (!$peminjaman) {
            $peminjamanAktif = $this->cariPeminjamanAktif(
                $eksemplar->id_eksemplar
            );

            if ($peminjamanAktif) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Buku ini tercatat dipinjam oleh anggota lain.',
                    'data' => [
                        'judul_buku' =>
                            $eksemplar->buku?->judul,

                        'nama_peminjam_aktif' =>
                            $peminjamanAktif->user?->nama ?? '-',

                        'status_peminjaman' =>
                            $peminjamanAktif->status_peminjaman,

                        'tanggal_pinjam' =>
                            $peminjamanAktif->tanggal_pinjam,

                        'tanggal_jatuh_tempo' =>
                            $peminjamanAktif->tanggal_jatuh_tempo,
                    ],
                ], 409);
            }

            return response()->json([
                'success' => false,
                'message' =>
                    'Tidak ada peminjaman aktif untuk anggota dan buku ini.',
                'data' => [
                    'judul_buku' =>
                        $eksemplar->buku?->judul,
                ],
            ], 404);
        }

        /*
         * Lanjutkan pengembalian hanya jika anggota
         * yang sedang scan memang peminjam tercatat.
         */
        $hasil = DB::transaction(function () use (
            $peminjaman,
            $eksemplar,
            $anggota
        ) {
            $hariIni = now()->startOfDay();

            $jatuhTempo = \Carbon\Carbon::parse(
                $peminjaman->tanggal_jatuh_tempo
            )->startOfDay();

            $hariTerlambat = $hariIni->greaterThan($jatuhTempo)
                ? (int) $jatuhTempo->diffInDays($hariIni)
                : 0;

            $denda = $hariTerlambat * 3000;

            $statusDenda = $denda > 0
                ? 'BELUM_LUNAS'
                : 'BELUM_ADA';

            $peminjaman->update([
                'tanggal_kembali' => $hariIni->toDateString(),
                'status_peminjaman' => 'DIKEMBALIKAN',
                'hari_terlambat' => $hariTerlambat,
                'denda' => $denda,
                'status_denda' => $statusDenda,
                'metode_identifikasi' => 'RFID',
            ]);

            $eksemplar->update([
                'status_eksemplar' => 'TERSEDIA',
            ]);

            AuditLog::create([
                'id_user' => $anggota->id_user,
                'aktivitas' => 'Pengembalian buku melalui RFID',
                'modul' => 'Pengembalian',
                'keterangan' => 'ID peminjaman: '
                    . $peminjaman->id_peminjaman
                    . ', denda: Rp'
                    . $denda,
            ]);

            return [
                'id_peminjaman' =>
                    $peminjaman->id_peminjaman,

                'nama_peminjam' =>
                    $anggota->nama,

                'judul_buku' =>
                    $eksemplar->buku?->judul,

                'hari_terlambat' =>
                    $hariTerlambat,

                'denda' =>
                    $denda,

                'status_denda' =>
                    $statusDenda,

                'tanggal_kembali' =>
                    $hariIni->toDateString(),
            ];
        });

        $this->simpanTransaksiTerakhir(
            $anggota,
            $eksemplar,
            'KEMBALI'
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian berhasil.',
            'data' => $hasil,
        ]);
    }

    /**
     * Mengirim status perangkat, informasi scan,
     * dan informasi transaksi terakhir.
     */
    public function statusPerangkat()
    {
        $device = RfidDevice::firstOrCreate(
            ['device_code' => 'RFID-01'],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        $device->refresh();

        $perangkatOnline = $device->last_seen_at !== null
            && $device->last_seen_at->greaterThanOrEqualTo(
                now()->subMinutes(2)
            );

        $data = [
            'device_name' => $device->device_name,
            'device_code' => $device->device_code,
            'mode' => $device->mode,
            'online' => $perangkatOnline,

            // Informasi koneksi perangkat.
            'last_seen_at' => $device->last_seen_at,

            // Informasi pemindaian terakhir.
            'last_uid' => $device->last_uid,
            'last_scan_type' => $device->last_scan_type,
            'last_scan_status' => $device->last_scan_status,
            'last_scan_name' => $device->last_scan_name,
            'last_scan_at' => $device->last_scan_at,

            // Informasi transaksi terakhir.
            'last_transaction_type' =>
                $device->last_transaction_type,

            'last_transaction_status' =>
                $device->last_transaction_status,

            'last_transaction_member' =>
                $device->last_transaction_member,

            'last_transaction_book' =>
                $device->last_transaction_book,

            'last_transaction_at' =>
                $device->last_transaction_at,
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            ...$data,
        ]);
    }

    /**
     * Menerima heartbeat dari ESP32.
     */
    public function heartbeat(Request $request)
    {
        $data = $request->validate([
            'device_code' => 'required|string|max:100',
        ]);

        $device = RfidDevice::firstOrCreate(
            ['device_code' => $data['device_code']],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        $device->update([
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Heartbeat diterima.',
            'device_code' => $device->device_code,
            'last_seen_at' => $device->fresh()->last_seen_at,
        ]);
    }

    /**
     * Menerima hasil pemindaian RFID dari ESP32.
     * Laravel mengidentifikasi UID berdasarkan database.
     */
    public function laporanScan(Request $request)
    {
        $data = $request->validate([
            'device_code' => 'required|string|max:100',
            'uid' => 'required|string|max:100',
            'tipe' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:100',
            'nama' => 'nullable|string|max:255',
        ]);

        $uidNormal = $this->normalisasiUid($data['uid']);

        if ($uidNormal === '') {
            return response()->json([
                'success' => false,
                'message' => 'UID RFID tidak valid.',
            ], 422);
        }

        $identifikasi = $this->identifikasiUid($uidNormal);

        $device = RfidDevice::firstOrCreate(
            ['device_code' => $data['device_code']],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        $waktuScan = now();

        $device->update([
            'last_seen_at' => $waktuScan,
            'last_uid' => $identifikasi['uid'],
            'last_scan_type' => $identifikasi['tipe'],
            'last_scan_status' => $identifikasi['status'],
            'last_scan_name' => $identifikasi['nama'],
            'last_scan_at' => $waktuScan,
        ]);

        $hasilScan = [
            'uid' => $identifikasi['uid'],
            'tipe' => $identifikasi['tipe'],
            'nama' => $identifikasi['nama'],
            'status' => $identifikasi['status'],
            'waktu' => $waktuScan,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Hasil scan berhasil disimpan.',
            'data' => $hasilScan,
        ]);
    }
}
