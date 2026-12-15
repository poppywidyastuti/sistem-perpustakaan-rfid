<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\LaporanBukuController;
use App\Http\Controllers\PembayaranPenggantianBukuController;

/*
|--------------------------------------------------------------------------
| KATALOG PUBLIK & LOGIN (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

Route::get('/', [BukuController::class, 'katalogPublik'])
    ->name('katalog');

Route::get('/login', [BukuController::class, 'katalogPublik'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| SISTEM PERPUSTAKAAN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('admin.auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | DATA ANGGOTA
    |--------------------------------------------------------------------------
    */

    // Halaman daftar anggota
    Route::get('/anggota', [AnggotaController::class, 'index'])
        ->name('anggota.index');

    // Halaman tambah anggota
    Route::get('/anggota/create', [AnggotaController::class, 'create'])
        ->name('anggota.create');

    // Simpan anggota baru
    Route::post('/anggota', [AnggotaController::class, 'store'])
        ->name('anggota.store');

    // Import Excel Anggota
    Route::post('/anggota/import', [AnggotaController::class, 'import'])
        ->name('anggota.import');

    // Export Excel Anggota
    Route::get('/anggota/export', [AnggotaController::class, 'export'])
        ->name('anggota.export');

    // Aktifkan anggota terpilih
    Route::post(
        '/anggota/activate-selected',
        [AnggotaController::class, 'activateSelected']
    )->name('anggota.activate-selected');

    // Nonaktifkan anggota terpilih
    Route::post(
        '/anggota/deactivate-selected',
        [AnggotaController::class, 'deactivateSelected']
    )->name('anggota.deactivate-selected');

    // Naik kelas otomatis anggota terpilih
    Route::post(
        '/anggota/naik-kelas-otomatis',
        [AnggotaController::class, 'naikKelasOtomatis']
    )->name('anggota.naik-kelas-otomatis');

    // Hapus anggota terpilih
    Route::delete(
        '/anggota/delete-selected',
        [AnggotaController::class, 'deleteSelected']
    )->name('anggota.delete-selected');

    // Hapus semua anggota
    Route::delete(
        '/anggota/delete-all',
        [AnggotaController::class, 'deleteAll']
    )->name('anggota.delete-all');

    // Halaman detail anggota
    Route::get('/anggota/{anggota}', [AnggotaController::class, 'show'])
        ->name('anggota.show');

    // Halaman edit anggota
    Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit'])
        ->name('anggota.edit');

    // Update data anggota
    Route::match(['put', 'patch'], '/anggota/{anggota}', [AnggotaController::class, 'update'])
        ->name('anggota.update');

    // Hapus anggota
    Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy'])
        ->name('anggota.destroy');


    /*
    |--------------------------------------------------------------------------
    | DATA BUKU
    |--------------------------------------------------------------------------
    */

    // Import Excel Buku
    Route::post(
        '/buku/import',
        [BukuController::class, 'import']
    )->name('buku.import');

    // Export Excel Buku
    Route::get(
        '/buku/export',
        [BukuController::class, 'export']
    )->name('buku.export');

    // Aktifkan buku terpilih
    Route::post(
        '/buku/activate-selected',
        [BukuController::class, 'activateSelected']
    )->name('buku.activateSelected');

    // Nonaktifkan buku terpilih
    Route::post(
        '/buku/deactivate-selected',
        [BukuController::class, 'deactivateSelected']
    )->name('buku.deactivateSelected');

    // Hapus buku terpilih
    Route::delete(
        '/buku/hapus-terpilih',
        [BukuController::class, 'destroySelected']
    )->name('buku.destroySelected');

    // Resource Buku
    Route::resource('buku', BukuController::class)
        ->except(['show'])
        ->parameters([
            'buku' => 'buku'
        ]);

    // Halaman Koleksi Buku
    Route::get(
        '/koleksi',
        [BukuController::class, 'koleksi']
    )->name('buku.koleksi');


    /*
    |--------------------------------------------------------------------------
    | DATA EKSEMPLAR BUKU
    |--------------------------------------------------------------------------
    */

    Route::resource('eksemplar', EksemplarBukuController::class)
        ->except(['show', 'edit', 'update'])
        ->parameters([
            'eksemplar' => 'eksemplar'
        ]);

    // Pasang RFID
    Route::post(
        'eksemplar/{eksemplar}/pasang-rfid',
        [EksemplarBukuController::class, 'pasangRfid']
    )->name('eksemplar.pasang-rfid');

    // Tes RFID
    Route::post(
        'eksemplar/{eksemplar}/tes-rfid',
        [EksemplarBukuController::class, 'tesRfid']
    )->name('eksemplar.tes-rfid');

    // Ganti RFID
    Route::post(
        'eksemplar/{eksemplar}/ganti-rfid',
        [EksemplarBukuController::class, 'gantiRfid']
    )->name('eksemplar.ganti-rfid');

    // Aktifkan eksemplar
    Route::post(
        'eksemplar/{eksemplar}/aktifkan',
        [EksemplarBukuController::class, 'aktifkan']
    )->name('eksemplar.aktifkan');

    // Nonaktifkan eksemplar
    Route::post(
        'eksemplar/{eksemplar}/nonaktifkan',
        [EksemplarBukuController::class, 'nonaktifkan']
    )->name('eksemplar.nonaktifkan');


    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::resource('peminjaman', PeminjamanController::class)
        ->except(['show'])
        ->parameters([
            'peminjaman' => 'peminjaman'
        ]);


    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        'pengembalian',
        [PengembalianController::class, 'index']
    )->name('pengembalian.index');

    Route::get(
        'pengembalian/create',
        [PengembalianController::class, 'create']
    )->name('pengembalian.create');

    Route::post(
        'pengembalian',
        [PengembalianController::class, 'store']
    )->name('pengembalian.store');

    Route::put('/pengembalian/{id}/edit-tanggal', [
        PengembalianController::class,
        'updateTanggalJatuhTempo'
    ])->name('pengembalian.update-tanggal');


    /*
    |--------------------------------------------------------------------------
    | DENDA
    |--------------------------------------------------------------------------
    */

    Route::get(
        'denda',
        [DendaController::class, 'index']
    )->name('denda.index');

    Route::post(
        'denda/{id}/bayar',
        [DendaController::class, 'bayar']
    )->name('denda.bayar');


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT & LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        'riwayat-laporan',
        [LaporanController::class, 'index']
    )->name('riwayat-laporan.index');

    Route::get(
        'riwayat-laporan/export',
        [LaporanController::class, 'export']
    )->name('riwayat-laporan.export');


    /*
    |--------------------------------------------------------------------------
    | AUDIT LOG
    |--------------------------------------------------------------------------
    */

    Route::get(
        'audit-log',
        [AuditLogController::class, 'index']
    )->name('audit.index');


    /*
    |--------------------------------------------------------------------------
    | LAPORAN BUKU HILANG DAN RUSAK
    |--------------------------------------------------------------------------
    */

    Route::resource('laporan-buku', LaporanBukuController::class)
        ->parameters([
            'laporan-buku' => 'laporanBuku'
        ]);

    Route::post(
        '/laporan-buku/{laporanBuku}/pembayaran',
        [PembayaranPenggantianBukuController::class, 'store']
    )->name('laporan-buku.pembayaran.store');


    /*
    |--------------------------------------------------------------------------
    | PENGATURAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pengaturan',
        [PengaturanController::class, 'index']
    )->name('pengaturan.index');

    // Ubah mode perangkat RFID
    Route::post(
        '/pengaturan/rfid/mode',
        [PengaturanController::class, 'updateMode']
    )->name('pengaturan.rfid.mode');

    Route::post(
        '/pengaturan/profil',
        [PengaturanController::class, 'updateProfil']
    )->name('pengaturan.profil');

    Route::post(
        '/pengaturan/password',
        [PengaturanController::class, 'updatePassword']
    )->name('pengaturan.password');

    Route::delete(
        '/pengaturan/hapus',
        [PengaturanController::class, 'hapusAkun']
    )->name('pengaturan.hapus');

});