<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DataPerangkatController;
use App\Http\Controllers\TambahPerangkatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelolaDataController;
use App\Http\Controllers\KelolaAkunController;

// Route Guest (Akses tanpa login)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// Route Protected (Wajib Login untuk Semua Role)
Route::middleware('auth')->group(function () {

    // 🌐 BISA DIAKSES OLEH ADMIN & USER BIASA
    // -------------------------------------------------------------------------
    // Data Perangkat & Export
    Route::get('/data-perangkat', [DataPerangkatController::class, 'index'])->name('data-perangkat');
    Route::get('/download-excel', [DataPerangkatController::class, 'export'])->name('download.excel');
    
    // Tambah Perangkat (User biasa hanya bisa akses rute ini)
    Route::get('/tambah-perangkat', [TambahPerangkatController::class, 'index'])->name('tambah-perangkat');
    Route::post('/tambah-perangkat', [TambahPerangkatController::class, 'store'])->name('tambah-perangkat.store');


    // =========================================================================
    // 🔒 KHUSUS ROLE ADMIN SAJA (Validasi langsung via Closure / Fungsi Pengecekan)
    // =========================================================================
    Route::group([], function () {
        
        // Menggunakan prefix fungsi pengecekan sebelum mengeksekusi route admin
        $adminCheck = function ($callback) {
            return function (...$args) use ($callback) {
                if (!Auth::check() || strtolower(Auth::user()->role) !== 'admin') {
                    return redirect('/data-perangkat')->with('error', 'Anda tidak memiliki hak akses.');
                }
                return $callback(...$args);
            };
        };

        // Dashboard (Kueri otomatis mengikuti isi database perangkat)
        Route::get('/dashboard', $adminCheck(function () {
            // 1. Ambil data untuk Grafik Status (OK vs NO OK)
            $statusOk = DB::table('perangkat')->where(DB::raw('LOWER(status)'), 'ok')->count();
            $statusNoOk = DB::table('perangkat')->where(DB::raw('LOWER(status)'), 'no ok')->count();

            // 2. Ambil data Jenis Perangkat secara OTOMATIS (Dinamis Grouping)
            $dataJenis = DB::table('perangkat')
                ->select('jenis_perangkat', DB::raw('count(*) as total'))
                ->whereNotNull('jenis_perangkat')
                ->groupBy('jenis_perangkat')
                ->get();

            // Pecah menjadi array labels (nama jenis) dan array data (jumlahnya)
            $jenisLabels = $dataJenis->pluck('jenis_perangkat')->toArray();
            $jenisTotals = $dataJenis->pluck('total')->toArray();

            // Kirim variabel ke view dashboard
            return view('dashboard', compact('statusOk', 'statusNoOk', 'jenisLabels', 'jenisTotals'));
        }))->name('dashboard');

        // Kelola Data
        Route::get('/kelola-data', $adminCheck([KelolaDataController::class, 'index']))->name('kelola-data.index');
        Route::post('/kelola-data/{tab}', $adminCheck([KelolaDataController::class, 'store']))->name('kelola-data.store');
        Route::put('/kelola-data/{tab}/{id}', $adminCheck([KelolaDataController::class, 'update']))->name('kelola-data.update');
        Route::delete('/kelola-data/{tab}/{id}', $adminCheck([KelolaDataController::class, 'destroy']))->name('kelola-data.destroy');
        
        // Kelola Akun
        Route::get('/kelola-akun', $adminCheck([KelolaAkunController::class, 'index']))->name('kelola-akun');
        Route::post('/kelola-akun', $adminCheck([KelolaAkunController::class, 'store']))->name('akun.store');
        Route::get('/kelola-akun/{username}/edit', $adminCheck([KelolaAkunController::class, 'edit']))->name('akun.edit');
        Route::put('/kelola-akun/update', $adminCheck([KelolaAkunController::class, 'update']))->name('akun.update');

        // Aksi Edit, Update, dan Delete Perangkat (Hanya Admin yang boleh memanipulasi data)
        Route::get('/perangkat/{no}/edit', $adminCheck([TambahPerangkatController::class, 'edit']))->name('perangkat.edit');
        Route::put('/perangkat/{no}', $adminCheck([TambahPerangkatController::class, 'update']))->name('perangkat.update');
        Route::delete('/perangkat/{no}', $adminCheck([TambahPerangkatController::class, 'destroy']))->name('perangkat.destroy');
    });
    // =========================================================================


    // Logout (Bisa diakses semua role)
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

});