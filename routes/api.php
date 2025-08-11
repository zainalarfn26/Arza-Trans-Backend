<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Cars;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/cars', function () {
    return Cars::with('type')->where('status', 'available')->get();
});

Route::get('/cars/{id}', function ($id) {
    return Cars::with('type')->findOrFail($id);
});

Route::post('/midtrans/callback', [\App\Http\Controllers\MidtransCallbackController::class, 'receive']);
