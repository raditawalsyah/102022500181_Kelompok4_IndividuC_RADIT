
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VehicleAssetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RakController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile dari Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Modul Barang
    Route::resource('barang', BarangController::class)
        ->except(['show']);

    // Modul Vendor
    Route::resource('vendor', VendorController::class)
        ->except(['show']);

    // Modul Armada
    Route::get('/kendaraan', [VehicleAssetController::class, 'daftarKendaraan'])
        ->name('vehicle_asset.daftar_kendaraan');

    Route::get('/kendaraan/tambah', [VehicleAssetController::class, 'tambahBaru'])
        ->name('vehicle_asset.tambahBaru');

    Route::post('/kendaraan', [VehicleAssetController::class, 'simpanBaru'])
        ->name('vehicle_asset.simpanBaru');

    Route::get('/kendaraan/{vehicle_asset}/edit', [VehicleAssetController::class, 'editKendaraan'])
        ->name('vehicle_asset.editKendaraan');

    Route::put('/kendaraan/{vehicle_asset}', [VehicleAssetController::class, 'update'])
        ->name('vehicle_asset.update');

    Route::delete('/kendaraan/{vehicle_asset}', [VehicleAssetController::class, 'destroy'])
        ->name('vehicle_asset.hapusKendaraan');

    // Modul Rak: Admin dan Petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('rak', RakController::class)
            ->except(['show', 'destroy']);
    });

    // Hapus Rak: khusus Admin
    Route::delete('/rak/{rak}', [RakController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('rak.destroy');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/barangs', function () {
    return \App\Models\Barang::all();
});
