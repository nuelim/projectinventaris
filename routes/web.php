<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Stok\PenerimaanController;
use App\Http\Controllers\Stok\ProdukController;
use App\Http\Controllers\Stok\PilihanInventarisController;
use App\Http\Controllers\Stok\BomController; // <-- TAMBAHKAN IMPOR INI
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Rute POST /login akan memproses data formulir (ditangani method login)
Route::post('/login', [LoginController::class, 'login']);

// Rute POST /logout untuk keluar (ditangani method logout)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('dashboard');
})->middleware('check.login'); // <-- INI PENTING!

Route::middleware('check.login')->group(function () {
    
    // Rute halaman Overview (Masih pakai function, karena belum ada controller)
    Route::get('/stok', function () {
        return view('stok.overview');
    })->name('stok.overview');

    // --- Rute untuk Penerimaan (sekarang pakai Controller) ---
    
    // (GET) Tampilkan halaman daftar/kanban
    Route::get('/stok/penerimaan', [PenerimaanController::class, 'index'])
         ->name('stok.penerimaan');

    // (GET) Tampilkan formulir "Buat Baru"
    Route::get('/stok/penerimaan/baru', [PenerimaanController::class, 'create'])
         ->name('stok.penerimaan.baru');

    // (POST) Simpan data dari formulir "Buat Baru"
    Route::post('/stok/penerimaan', [PenerimaanController::class, 'store'])
         ->name('stok.penerimaan.store');

    Route::get('/stok/penerimaan/{penerimaan}/edit', [PenerimaanController::class, 'edit'])
         ->name('stok.penerimaan.edit');
         
    // (PUT) Simpan perubahan dari formulir "Edit"
    Route::put('/stok/penerimaan/{penerimaan}', [PenerimaanController::class, 'update'])
         ->name('stok.penerimaan.update');

    // (DELETE) Hapus data
    Route::delete('/stok/penerimaan/{penerimaan}', [PenerimaanController::class, 'destroy'])
         ->name('stok.penerimaan.destroy');

    Route::get('/stok/produk', [ProdukController::class, 'index'])->name('stok.produk.index');
    Route::get('/stok/produk/baru', [ProdukController::class, 'create'])->name('stok.produk.baru');
    Route::post('/stok/produk', [ProdukController::class, 'store'])->name('stok.produk.store');
    Route::get('/stok/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('stok.produk.edit');
    Route::put('/stok/produk/{produk}', [ProdukController::class, 'update'])->name('stok.produk.update');
    Route::delete('/stok/produk/{produk}', [ProdukController::class, 'destroy'])->name('stok.produk.destroy');

    Route::post('/stok/pilihan/store', [PilihanInventarisController::class, 'store'])
         ->name('stok.pilihan.store');

     Route::get('/stok/produk/{produk}/bom', [ProdukController::class, 'showBoms'])
         ->name('stok.produk.bom');

     Route::get('/stok/produk/{produk}/bom/baru', [BomController::class, 'create'])
         ->name('stok.produk.bom.baru');
    
    // Menyimpan form "Baru"
    Route::post('/stok/produk/{produk}/bom', [BomController::class, 'store'])
         ->name('stok.produk.bom.store');

     Route::get('/stok/produk/{produk}/bom/{bom}/edit', [BomController::class, 'edit'])
         ->name('stok.produk.bom.edit');
         
    // (PUT) Simpan perubahan dari form Edit
    Route::put('/stok/produk/{produk}/bom/{bom}', [BomController::class, 'update'])
         ->name('stok.produk.bom.update');

    // (DELETE) Hapus BOM
    Route::delete('/stok/produk/{produk}/bom/{bom}', [BomController::class, 'destroy'])
         ->name('stok.produk.bom.destroy');

     Route::post('/stok/penerimaan/{penerimaan}/validasi', [PenerimaanController::class, 'validasi'])
         ->name('stok.penerimaan.validasi');
});
