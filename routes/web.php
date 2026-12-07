<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BobotKriteriaController;
use App\Http\Controllers\HasilKurasiController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PenilaianKuratorController;
use App\Http\Controllers\PeriodeKurasiController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }

    return view('login');
})->name('login');

Route::post('/', [AuthController::class, 'authenticate']);
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot Password Routes
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::view('/tentang-aruna', 'tentang')->name('tentang');

    // ==========================================
    // ROLE: ADMIN
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        // Kriteria Management
        Route::get('/admin/kriteria', [KriteriaController::class, 'index'])->name('admin.kriteria');
        Route::post('/admin/kriteria/{id}', [KriteriaController::class, 'update'])->name('admin.kriteria.update');
        Route::post('/admin/kriteria/skala/toggle', [KriteriaController::class, 'toggleSkala'])->name('admin.kriteria.toggle-skala');
        Route::post('/admin/kriteria/skala/update', [KriteriaController::class, 'updateSkala'])->name('admin.kriteria.update-skala');

        // Bobot Kriteria Management
        Route::get('/admin/bobot', [BobotKriteriaController::class, 'index'])->name('admin.bobot.index');
        Route::post('/admin/bobot/calculate', [BobotKriteriaController::class, 'calculate'])->name('admin.bobot.calculate');

        // User Management
        Route::get('/admin/user', [UserController::class, 'index'])->name('admin.user');
        Route::post('/admin/user', [UserController::class, 'store'])->name('admin.user.store');
        Route::post('/admin/user/{id}/update', [UserController::class, 'update'])->name('admin.user.update');
        Route::post('/admin/user/{id}/delete', [UserController::class, 'destroy'])->name('admin.user.delete');

        // Produk Management
        Route::get('/admin/produk', [ProdukController::class, 'index'])->name('admin.produk');
        Route::post('/admin/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
        Route::post('/admin/produk/{id}/update', [ProdukController::class, 'update'])->name('admin.produk.update');
        Route::post('/admin/produk/{id}/delete', [ProdukController::class, 'destroy'])->name('admin.produk.delete');
        Route::post('/admin/produk/{id}/legalitas', [ProdukController::class, 'updateLegalitas'])->name('admin.produk.legalitas');
        Route::get('/admin/produk/template', [ProdukController::class, 'downloadTemplate'])->name('admin.produk.template');
        Route::post('/admin/produk/import', [ProdukController::class, 'import'])->name('admin.produk.import');

        // Manajemen Kurasi (Periode)
        Route::get('/admin/kurasi', [PeriodeKurasiController::class, 'index'])->name('admin.kurasi.index');
        Route::post('/admin/kurasi', [PeriodeKurasiController::class, 'store'])->name('admin.kurasi.store');
        Route::post('/admin/kurasi/{id}/update', [PeriodeKurasiController::class, 'update'])->name('admin.kurasi.update');
        Route::post('/admin/kurasi/{id}/delete', [PeriodeKurasiController::class, 'destroy'])->name('admin.kurasi.delete');

        // Manajemen Produk dalam Periode Kurasi
        Route::get('/admin/kurasi/{id}/produk', [PeriodeKurasiController::class, 'manageProduk'])->name('admin.kurasi.produk');
        Route::post('/admin/kurasi/{id}/produk', [PeriodeKurasiController::class, 'storeProduk'])->name('admin.kurasi.produk.store');
    });

    // ==========================================
    // ROLE: KURATOR
    // ==========================================
    Route::middleware('role:kurator')->group(function () {
        Route::get('/kurator/penilaian', [PenilaianKuratorController::class, 'index'])->name('kurator.penilaian.index');
        Route::get('/kurator/penilaian/{id_periode}', [PenilaianKuratorController::class, 'detailPeriode'])->name('kurator.penilaian.detail');
        Route::get('/kurator/penilaian/{id_periode}/workspace/{id_alternatif?}', [PenilaianKuratorController::class, 'workspace'])->name('kurator.penilaian.workspace');
        Route::post('/kurator/penilaian/{id_periode}/workspace/{id_alternatif}/kriteria/{id_kriteria}', [PenilaianKuratorController::class, 'storePenilaian'])->name('kurator.penilaian.store');
        Route::post('/kurator/penilaian/{id_periode}/workspace/{id_alternatif}/komentar', [PenilaianKuratorController::class, 'storeKomentar'])->name('kurator.penilaian.komentar');
        Route::post('/kurator/penilaian/{id_periode}/selesaikan', [PenilaianKuratorController::class, 'selesaikanKurasi'])->name('kurator.penilaian.selesaikan');
        Route::get('/kurator/penilaian/{id_periode}/selesai', [PenilaianKuratorController::class, 'halamanSelesai'])->name('kurator.penilaian.selesai');
    });

    // ==========================================
    // HASIL KURASI (ADMIN & KURATOR)
    // ==========================================
    Route::middleware('role:admin,kurator')->group(function () {
        Route::get('/hasil-kurasi', [HasilKurasiController::class, 'index'])->name('hasil.index');
        Route::get('/hasil-kurasi/{id}', [HasilKurasiController::class, 'detail'])->name('hasil.detail');
        Route::get('/hasil-kurasi/{id}/cetak', [HasilKurasiController::class, 'cetak'])->name('hasil.cetak');
        Route::post('/hasil-kurasi/{id_periode}/validate/{id_alternatif}', [HasilKurasiController::class, 'validateOverride'])->name('hasil.validate_override');
        Route::post('/hasil-kurasi/{id_periode}/validate/{id_alternatif}/cancel', [HasilKurasiController::class, 'cancelOverride'])->name('hasil.cancel_override');
    });
});
