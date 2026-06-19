<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Di sinilah semua URL/alamat website didaftarkan.
| Ketika user mengakses URL, Laravel akan mencocokkan dengan route di sini
| dan menjalankan Controller yang sesuai.
|--------------------------------------------------------------------------
*/

// Redirect halaman awal ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route CRUD Mahasiswa (7 route otomatis: index, create, store, show, edit, update, destroy)
Route::resource('mahasiswa', MahasiswaController::class);

// Route CRUD Dosen
Route::resource('dosen', DosenController::class);