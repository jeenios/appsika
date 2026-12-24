<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AbsensiPublikController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\PeriodeGajiController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\TukangController;


Route::middleware('guest:web,tukang')->group(function () {

    Route::get('/login', [AuthController::class, 'index'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});



Route::get('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:web,tukang')
    ->name('logout');


Route::middleware('auth:web,tukang')->group(function () {

    // Daftar kehadiran
    Route::get('/kehadirans', [KehadiranController::class, 'index'])
        ->name('kehadirans.index');

    // Halaman check in
    Route::get('/kehadirans/create', [KehadiranController::class, 'create'])
        ->name('kehadirans.create');

    // Halaman check out
    Route::get('/kehadirans/checkout', [KehadiranController::class, 'checkout'])
        ->name('kehadirans.checkout');

    // Proses check in dan check out
    Route::post('/kehadirans', [KehadiranController::class, 'store'])
        ->name('kehadirans.store');

    // Verifikasi QR Code
    Route::post('/kehadirans/verifikasi-qr', [KehadiranController::class, 'verifikasiQr'])
        ->name('kehadirans.verifikasi-qr');

    // Gaji
    Route::middleware('auth:tukang')->group(function () {

        Route::get('/gaji-saya', [PenggajianController::class, 'gajiSaya'])
            ->name('penggajians.gaji-saya');
    });
});


Route::middleware(['auth:web', 'role:admin,mandor'])->group(function () {

    // Edit kehadiran
    Route::get('/kehadirans/{kehadiran}/edit', [KehadiranController::class, 'edit'])
        ->name('kehadirans.edit');

    // Update kehadiran
    Route::put('/kehadirans/{kehadiran}', [KehadiranController::class, 'update'])
        ->name('kehadirans.update');

    // Hapus kehadiran
    Route::delete('/kehadirans/{kehadiran}', [KehadiranController::class, 'destroy'])
        ->name('kehadirans.destroy');
});


Route::middleware(['auth:web', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('users', UserController::class);

    Route::resource('proyeks', ProyekController::class);

    Route::get('/proyeks/{proyek}/qr', [ProyekController::class, 'showQr'])
        ->name('proyeks.qr');

    Route::get('/proyeks/{proyek}/qr/download', [ProyekController::class, 'downloadQr'])
        ->name('proyeks.qr.download');

    Route::resource('tukangs', TukangController::class);

    Route::get('/tukangs/{tukang}/qr', [TukangController::class, 'showQr'])
        ->name('tukangs.qr');

    Route::get('/tukangs/{tukang}/qr/download', [TukangController::class, 'downloadQr'])
        ->name('tukangs.qr.download');

    Route::resource('periodegajis', PeriodeGajiController::class);

    Route::get('/penggajians/data-otomatis', [PenggajianController::class, 'getDataOtomatis'])
        ->name('penggajians.data-otomatis');

    Route::get('/penggajians/export-pdf', [PenggajianController::class, 'exportPdf'])
        ->name('penggajians.export-pdf');

    Route::resource('penggajians', PenggajianController::class)
        ->except(['show']);
});


Route::middleware(['auth:web', 'role:admin,mandor'])->group(function () {

    Route::resource('lemburs', LemburController::class);
});

Route::get('/', function () {

    // Jika Tukang login
    if (Auth::guard('tukang')->check()) {
        return redirect()->route('kehadirans.index');
    }

    // Jika Admin atau Mandor login
    if (Auth::guard('web')->check()) {

        $user = Auth::guard('web')->user();

        if ($user->role === 'admin') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'mandor') {
            return redirect()->route('lemburs.index');
        }
    }

    return redirect()->route('login');
});
