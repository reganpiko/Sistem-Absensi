<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Middleware\CheckRole;
use App\Models\FotoAbsen;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    // Jika pengguna sudah login
    if (Auth::check()) {
        // Cek rolenya, arahkan ke dashboard masing-masing
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/karyawan/dashboard');
    }
    
    // Jika belum login, baru lempar ke form login
    return redirect('/login');
});

// Rute khusus tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// Rute logout untuk yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute untuk Admin
Route::middleware(['auth', CheckRole::class.':admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/absen/export', [AdminController::class, 'exportExcel'])->name('admin.export');
});

// Rute untuk Karyawan
Route::middleware(['auth', CheckRole::class.':karyawan'])->group(function () {
    Route::get('/karyawan/dashboard', [KaryawanController::class, 'index']);
    
    Route::post('/karyawan/absen', [KaryawanController::class, 'storeAbsen']);

    Route::post('/karyawan/absen-pulang', [KaryawanController::class, 'absenPulang']);

    Route::post('/karyawan/absen-reset', [KaryawanController::class, 'resetAbsen'])->name('absen.reset');
});

Route::get('/foto-absen/{id}', function ($id) {
    $foto = FotoAbsen::findOrFail($id);

    if (!Storage::disk('local')->exists($foto->path_file)) {
        abort(404);
    }

    return Storage::disk('local')->response($foto->path_file);
})->middleware('auth')->name('foto.absen');