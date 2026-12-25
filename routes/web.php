<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\PeriodeGajiController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\TukangController;

// Pengalihan user yang sudah login ditangani di AuthController@index
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout');

// Semua role yang sudah login
Route::middleware('auth:web')->group(function () {

    Route::get('/kehadirans', [KehadiranController::class, 'index'])->name('kehadirans.index');
    Route::get('/kehadirans/create', [KehadiranController::class, 'create'])->name('kehadirans.create');
    Route::get('/kehadirans/checkout', [KehadiranController::class, 'checkout'])->name('kehadirans.checkout');
    Route::post('/kehadirans', [KehadiranController::class, 'store'])->name('kehadirans.store');
    Route::post('/kehadirans/verifikasi-qr', [KehadiranController::class, 'verifikasiQr'])
        ->name('kehadirans.verifikasi-qr');

    Route::get('/gaji-saya', [PenggajianController::class, 'gajiSaya'])
        ->middleware('role:tukang')
        ->name('penggajians.gaji-saya');
});

// Admin dan mandor: kelola kehadiran
Route::middleware(['auth:web', 'role:admin,mandor'])->group(function () {

    Route::get('/kehadirans/{kehadiran}/edit', [KehadiranController::class, 'edit'])->name('kehadirans.edit');
    Route::put('/kehadirans/{kehadiran}', [KehadiranController::class, 'update'])->name('kehadirans.update');
    Route::delete('/kehadirans/{kehadiran}', [KehadiranController::class, 'destroy'])->name('kehadirans.destroy');
});

// Data diri dan QR milik tukang yang login
Route::middleware(['auth:web', 'role:tukang'])->group(function () {

    Route::get('/data-saya', [TukangController::class, 'dataSaya'])
        ->name('tukangs.data-saya');

    Route::get('/data-saya/qr', [TukangController::class, 'showQrSaya'])
        ->name('tukangs.data-saya.qr');

    Route::get('/data-saya/qr/download', [TukangController::class, 'downloadQrSaya'])
        ->name('tukangs.data-saya.qr.download');
});

// Khusus admin
Route::middleware(['auth:web', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);

    Route::resource('proyeks', ProyekController::class);
    Route::get('/proyeks/{proyek}/qr', [ProyekController::class, 'showQr'])->name('proyeks.qr');
    Route::get('/proyeks/{proyek}/qr/download', [ProyekController::class, 'downloadQr'])->name('proyeks.qr.download');

    Route::resource('tukangs', TukangController::class)->except(['show']);
    Route::get('/tukangs/{tukang}/qr', [TukangController::class, 'showQr'])->name('tukangs.qr');
    Route::get('/tukangs/{tukang}/qr/download', [TukangController::class, 'downloadQr'])->name('tukangs.qr.download');

    Route::resource('periodegajis', PeriodeGajiController::class);

    Route::get('/penggajians/data-otomatis', [PenggajianController::class, 'getDataOtomatis'])
        ->name('penggajians.data-otomatis');
    Route::get('/penggajians/export-pdf', [PenggajianController::class, 'exportPdf'])
        ->name('penggajians.export-pdf');
    Route::resource('penggajians', PenggajianController::class)->except(['show']);
});

// Khusus mandor: lembur
Route::middleware(['auth:web', 'role:mandor'])->group(function () {

    Route::resource('lemburs', LemburController::class)->except(['show']);
});

Route::get('/', function () {

    if (!Auth::guard('web')->check()) {
        return redirect()->route('login');
    }

    return match (Auth::guard('web')->user()->role) {
        'admin' => redirect()->route('dashboard'),
        'mandor' => redirect()->route('lemburs.index'),
        'tukang' => redirect()->route('tukangs.data-saya'),
        default => abort(403, 'Role tidak dikenali.'),
    };
});
