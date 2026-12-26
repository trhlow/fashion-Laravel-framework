<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Xác thực – Long
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'create'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/dang-ky', [RegisterController::class, 'create'])->name('register');
    Route::post('/dang-ky', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/dang-xuat', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Quản trị – mọi route admin đặt trong nhóm này
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // shortcut: view tạm, dữ liệu Dashboard làm ở bước 6.3
    Route::view('/', 'admin.dashboard')->name('dashboard');
});
