
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RfidController;
use App\Http\Controllers\Api\DendaApiController;

/*
|--------------------------------------------------------------------------
| API RFID Smart Library
|--------------------------------------------------------------------------
| Endpoint komunikasi antara ESP32 RFID dengan Laravel.
|--------------------------------------------------------------------------
*/

// Data buku dan anggota untuk ESP32.
Route::get('/rfid/buku', [RfidController::class, 'daftarBuku']);
Route::get('/rfid/anggota', [RfidController::class, 'daftarAnggota']);


// Informasi denda berdasarkan UID kartu anggota.
Route::get(
    '/rfid/denda/anggota/{uid_kartu}',
    [DendaApiController::class, 'dendaAnggota']
);


// Transaksi peminjaman dan pengembalian.
Route::post('/rfid/transaksi', [RfidController::class, 'transaksi']);


// Komunikasi perangkat RFID.
Route::prefix('rfid/device')->group(function () {

    // Mengambil mode perangkat RFID dari Laravel.
    Route::get('/status', [RfidController::class, 'statusPerangkat']);

    // Mengirim heartbeat untuk menandakan perangkat aktif.
    Route::post('/heartbeat', [RfidController::class, 'heartbeat']);

    // Mengirim UID dan hasil pemindaian RFID ke Laravel.
    Route::post('/scan', [RfidController::class, 'laporanScan']);

});
