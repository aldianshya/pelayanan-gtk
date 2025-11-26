<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminUserController;

// ================= AUTH =================
Route::get('/login', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// ================= ADMIN =================
Route::get('/dashboard/admin', [DashboardController::class, 'admin']);

// CRUD Akun Sekolah
// Route::get('/admin/admin/users', [AdminAdminUserController::class, 'index']);
// Route::get('/admin/admin/users/create', [AdminAdminUserController::class, 'create']);
// Route::post('/admin/admin/users', [AdminAdminUserController::class, 'store']);
// Route::get('/admin/admin/users/{id}/edit', [AdminAdminUserController::class, 'edit']);
// Route::post('/admin/admin/users/{id}', [AdminAdminUserController::class, 'update']);
// Route::get('/admin/admin/users/{id}/delete', [AdminAdminUserController::class, 'destroy']);
Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

// Proses layanan
Route::get('/admin/layanan', [LayananController::class, 'indexAdmin']);
Route::get('/admin/layanan/{id}', [LayananController::class, 'proses']);
Route::post('/admin/layanan/{id}', [LayananController::class, 'updateAdmin']);

Route::get('/layanan', [LayananController::class, 'indexadmin'])->name('admin.layanan.index');
Route::get('/layanan/{id}', [LayananController::class, 'show'])->name('admin.layanan.show');
Route::post('/layanan/{id}/approve', [LayananController::class, 'approve'])->name('admin.layanan.approve');
Route::post('/layanan/{id}/reject', [LayananController::class, 'reject'])->name('admin.layanan.reject');
Route::post('/admin/layanan/{id}/upload-hasil', [LayananController::class, 'uploadHasil'])
    ->name('admin.layanan.uploadHasil');

// ================= SEKOLAH =================
Route::get('/dashboard/sekolah', [DashboardController::class, 'sekolah']);

// Ajukan layanan
Route::get('/sekolah/layanan', [LayananController::class, 'indexSekolah'])->name('sekolah.layanan.index');
Route::get('/sekolah/layanan/create', [LayananController::class, 'createSekolah']);
Route::post('/sekolah/layanan', [LayananController::class, 'storeSekolah']);
