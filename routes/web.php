<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
})->name('home');
// --- CÁC ROUTE PUBLIC (Chưa đăng nhập) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- CÁC ROUTE YÊU CẦU ĐĂNG NHẬP (Nhân viên & Admin đều vào được) ---

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');;


    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// --- CÁC ROUTE CHỈ DÀNH CHO ADMIN ---
Route::middleware(['auth', 'is_admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard'); // Trang tổng quan admin
    })->name('admin.index');

    // Khai báo tự động toàn bộ 7 route CRUD cho quản lý User
    Route::resource('/admin/users', UserController::class);
});
