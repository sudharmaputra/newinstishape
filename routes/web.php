<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodSearchController;
use App\Http\Controllers\ManageMakananController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\MakananController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('landing'))->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');
    Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi');
    Route::get('/makanan', [MakananController::class, 'index'])->name('makanan.index');
    Route::get('/blog', [BlogController::class, 'publicIndex'])->name('blog.index');
    Route::get('/kontak', function () {
        $admin = \App\Models\User::where('role', 'admin')->first();
        return view('kontak', compact('admin'));
    })->name('kontak');
    Route::post('/makanan/{makanan}/suka', [MakananController::class, 'toggleSuka'])->name('makanan.suka');
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('admin.pengguna');
    Route::get('/admin/manage-makanan', [ManageMakananController::class, 'index'])->name('admin.manage-makanan.index');
    Route::patch('/admin/manage-makanan/{makanan}', [ManageMakananController::class, 'update'])->name('admin.manage-makanan.update');
    Route::delete('/admin/manage-makanan/{makanan}', [ManageMakananController::class, 'destroy'])->name('admin.manage-makanan.destroy');
    Route::get('/admin/manage-makanan/report', [ManageMakananController::class, 'report'])->name('admin.manage-makanan.report');
    Route::get('/admin/report/all', [ReportController::class, 'allReport'])->name('admin.report.all');
    Route::get('/admin/report/user/{user}', [ReportController::class, 'userReport'])->name('admin.report.user');
    Route::resource('/admin/user', UserController::class)->names('admin.user');
    Route::resource('/admin/blog', BlogController::class)->names('admin.blog');
    Route::get('/admin/cari-makanan', [FoodSearchController::class, 'index'])->name('admin.food-search');
    Route::get('/admin/cari-makanan/detail', [FoodSearchController::class, 'detail'])->name('admin.food-search.detail');
    Route::post('/admin/cari-makanan', [FoodSearchController::class, 'store'])->name('admin.food-search.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
