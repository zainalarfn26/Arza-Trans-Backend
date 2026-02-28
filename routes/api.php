<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Cars;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::get('/cars', function () {
    return Cars::with('type')->where('status', 'available')->get();
});

Route::get('/cars/{id}', function ($id) {
    return Cars::with('type')->findOrFail($id);
});

// Admin API routes for user management
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index']);
    Route::get('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'show']);
    Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store']);
    Route::put('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'update']);
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy']);
});

Route::post('/midtrans/callback', [\App\Http\Controllers\MidtransCallbackController::class, 'receive']);
