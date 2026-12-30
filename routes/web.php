<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');

// Xác thực – Long
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'create'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/dang-ky', [RegisterController::class, 'create'])->name('register');
    Route::post('/dang-ky', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/quen-mat-khau', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/quen-mat-khau', [PasswordResetController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/dat-lai-mat-khau/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/dat-lai-mat-khau', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::post('/dang-xuat', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Giỏ hàng, thanh toán, đơn hàng – Bảo
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang', [CartController::class, 'store'])->name('cart.add');
Route::patch('/gio-hang/{variant}', [CartController::class, 'update'])->whereNumber('variant')->name('cart.update');
Route::delete('/gio-hang/{variant}', [CartController::class, 'destroy'])->whereNumber('variant')->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/thanh-toan/thanh-cong/{code}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/don-hang', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/don-hang/{code}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/don-hang/{code}/huy', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Tài khoản – Long
    Route::get('/tai-khoan', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/tai-khoan', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/tai-khoan/mat-khau', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Quản trị – mọi route admin đặt trong nhóm này
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // shortcut: view tạm, dữ liệu Dashboard làm ở bước 6.3
    Route::view('/', 'admin.dashboard')->name('dashboard');

    // Đơn hàng – Bảo
    Route::get('/don-hang', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/don-hang/{order:code}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/don-hang/{order:code}/trang-thai', [AdminOrderController::class, 'update'])->name('orders.update');

    // Người dùng – Long
    Route::get('/nguoi-dung', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/nguoi-dung/{user}', [AdminUserController::class, 'update'])->name('users.update');
});
