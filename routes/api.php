<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    Route::prefix('products')->name('products.')->group(function () {
        Route::delete('bulk-destroy', [ProductController::class, 'bulkDestroy'])->name('bulk-destroy');
    });

    Route::apiResource('products', ProductController::class);
});
