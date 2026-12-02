<?php

use Illuminate\Support\Facades\Route;

// Backend chỉ cung cấp API; giao diện nằm ở thư mục frontend (React).
Route::get('/', function () {
    return response()->json([
        'app' => config('app.name'),
        'message' => 'Shop Online API đang chạy. Các endpoint nằm dưới /api.',
    ]);
});
