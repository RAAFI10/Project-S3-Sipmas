<?php

// use App\Http\Controllers\PengaduanController;
// use App\Http\Controllers\TanggapanController;
// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\PetugasController;
// use App\Http\Controllers\MasyarakatController;


use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanExportController;
use App\Http\Controllers\MasyarakatController;

Route::get('/', function () {
    return redirect()->route('login');
});



// auth
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login']);
Route::get('register', [AuthController::class,'showRegister'])->name('register');
Route::post('register', [AuthController::class,'register']);
Route::post('logout', [AuthController::class,'logout'])->name('logout');

// dashboard
Route::middleware(['auth'])->group(function(){
    Route::get('/home', [DashboardController::class,'index'])->name('home');

    Route::middleware('role:masyarakat')->group(function(){
        Route::resource('pengaduan', PengaduanController::class);
        Route::get('masyarakat/dashboard', [MasyarakatController::class,'dashboard'])->name('masyarakat.dashboard');
    });

    Route::middleware('role:petugas')->group(function(){
        Route::get('petugas/dashboard', [PetugasController::class,'dashboard'])->name('petugas.dashboard');
        Route::get('petugas/pengaduan', [PetugasController::class,'index'])->name('petugas.pengaduan.index');
        Route::get('petugas/pengaduan/{pengaduan}', [PetugasController::class,'show'])->name('petugas.pengaduan.show');
        Route::post('pengaduan/{id}/tanggapan', [TanggapanController::class,'store']);
        Route::post('petugas/pengaduan/{pengaduan}/status', [PetugasController::class,'updateStatus']);
        Route::get('petugas/tanggapan/riwayat', [PetugasController::class,'riwayatTanggapan'])->name('petugas.tanggapan.riwayat');
    });

    Route::middleware('role:admin')->group(function(){
        Route::get('admin/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::prefix('admin')->name('admin.')->group(function(){
            Route::resource('users', AdminController::class)->only(['index','create','store','edit','update','destroy']);
            Route::post('users/{user}/reset-password', [AdminController::class,'resetPassword'])->name('users.reset-password');
        });
        Route::resource('kategori', \App\Http\Controllers\KategoriController::class);
        Route::get('admin/pengaduan', [AdminController::class,'listPengaduan'])->name('admin.pengaduan');
        Route::get('admin/pengaduan/{pengaduan}', [AdminController::class,'showPengaduan'])->name('admin.pengaduan.show');
        Route::post('admin/pengaduan/{pengaduan}/status', [AdminController::class,'updateStatusPengaduan'])->name('admin.pengaduan.updateStatus');
        Route::post('admin/pengaduan/{pengaduan}/mark-seen', [AdminController::class,'markAsSeen'])->name('admin.pengaduan.markAsSeen');
        Route::get('export/pdf', [LaporanExportController::class,'exportPdf'])->name('export.pdf');
    });

    // profile
    Route::get('profile', [ProfileController::class,'index'])->name('profile.index');
    Route::post('profile', [ProfileController::class,'update'])->name('profile.update');
    Route::post('profile/password', [ProfileController::class,'updatePassword'])->name('profile.password');
});





// (Duplicate route groups removed — routes are defined above inside the auth middleware group)
