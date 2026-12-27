<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MaritimeCourseController as AdminMaritimeCourseController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PelatihanBahariController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/pelatihan-bahari', [PelatihanBahariController::class, 'index'])->name('pelatihan-bahari');

// Autentikasi Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Panel Admin (wajib login)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/courses', [AdminMaritimeCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [AdminMaritimeCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminMaritimeCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}', [AdminMaritimeCourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/edit', [AdminMaritimeCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminMaritimeCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminMaritimeCourseController::class, 'destroy'])->name('courses.destroy');
});
