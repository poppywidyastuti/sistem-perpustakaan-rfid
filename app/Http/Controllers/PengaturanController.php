<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RfidDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     */
    public function index()
    {
        $userId = session('user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Sesi login berakhir. Silakan login kembali.');
        }

        // Mengambil atau membuat perangkat RFID.
        $device = RfidDevice::firstOrCreate(
            ['device_code' => 'RFID-01'],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        // Memeriksa status koneksi perangkat.
        $perangkatOnline = $device->last_seen_at !== null
            && $device->last_seen_at->greaterThan(now()->subMinutes(2));

        // Data pemindaian RFID terakhir.
        $scanTerakhir = [
            'uid' => $device->last_uid,
            'tipe' => $device->last_scan_type,
            'status' => $device->last_scan_status,
            'nama' => $device->last_scan_name,
            'waktu' => $device->last_scan_at,
        ];

        // Data transaksi RFID terakhir.
        $transaksiTerakhir = [
            'jenis' => $device->last_transaction_type,
            'status' => $device->last_transaction_status,
            'nama_peminjam' => $device->last_transaction_member,
            'judul_buku' => $device->last_transaction_book,
            'waktu' => $device->last_transaction_at,
        ];

        return view('pengaturan.index', [
            'user' => $user,
            'device' => $device,
            'perangkatOnline' => $perangkatOnline,
            'scanTerakhir' => $scanTerakhir,
            'transaksiTerakhir' => $transaksiTerakhir,
        ]);
    }

    /**
     * Mengubah mode operasional perangkat RFID.
     */
    public function updateMode(Request $request)
    {
        $data = $request->validate([
            'mode' => 'required|in:TRANSAKSI,CEK_RFID,STANDBY',
        ], [
            'mode.required' => 'Mode perangkat wajib dipilih.',
            'mode.in' => 'Mode perangkat tidak valid.',
        ]);

        $device = RfidDevice::firstOrCreate(
            ['device_code' => 'RFID-01'],
            [
                'device_name' => 'Smart Library RFID',
                'mode' => 'TRANSAKSI',
            ]
        );

        $device->update([
            'mode' => $data['mode'],
        ]);

        return back()->with(
            'success',
            'Mode perangkat RFID berhasil diubah menjadi '
                . $data['mode'] . '.'
        );
    }

    /**
     * Memperbarui profil pengguna.
     */
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 255 karakter.',
        ]);

        $user = User::find(session('user_id'));

        if (!$user) {
            return back()->with(
                'error',
                'User tidak ditemukan. Silakan login ulang.'
            );
        }

        $user->nama = $request->nama;
        $user->save();

        session([
            'user_nama' => $user->nama,
        ]);

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::find(session('user_id'));

        if (!$user) {
            return back()->with(
                'error',
                'User tidak ditemukan. Silakan login ulang.'
            );
        }

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->password = Hash::make($request->password_baru);
        $user->save();

        return back()->with(
            'success',
            'Password berhasil diubah.'
        );
    }

    /**
     * Menghapus akun pengguna.
     */
    public function hapusAkun(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = User::find(session('user_id'));

        if (!$user) {
            return back()->with(
                'error',
                'User tidak ditemukan.'
            );
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password yang dimasukkan tidak sesuai.',
            ]);
        }

        // Mencegah penghapusan administrator terakhir.
        if (
            strtoupper((string) $user->role) === 'ADMIN' &&
            User::whereRaw('UPPER(role) = ?', ['ADMIN'])->count() <= 1
        ) {
            return back()->with(
                'error',
                'Akun administrator terakhir tidak dapat dihapus.'
            );
        }

        // Menghapus sesi pengguna.
        $request->session()->forget([
            'user_id',
            'user_nama',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Menghapus akun pengguna.
        $user->delete();

        return redirect()->route('login')
            ->with(
                'success',
                'Akun berhasil dihapus.'
            );
    }
}
