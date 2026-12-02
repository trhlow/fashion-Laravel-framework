<?php

use Illuminate\Support\Facades\Route;

// Tất cả route trong file này tự động có tiền tố /api
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'time' => now()->toIso8601String(),
    ]);
});
