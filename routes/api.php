<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\User\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'Login']);


Route::middleware('auth:sanctum', 'admin')->group(function () {
    Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'Store']);
    Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'Index']);
    Route::get('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'Show']);
    Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'Update']);
    Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'Destroy']);

    // product routes

    Route::post('/products', [App\Http\Controllers\ProductController::class, 'Store']);
    Route::get('/products', [App\Http\Controllers\ProductController::class, 'Index']);
    Route::get('/products/{id}', [App\Http\Controllers\ProductController::class, 'Show']);
    Route::put('/products/{id}', [App\Http\Controllers\ProductController::class, 'Update']);
    Route::delete('/products/{id}', [App\Http\Controllers\ProductController::class, 'Destroy']);
    Route::get('/products/search', [ProductController::class, 'Search']);


    // order routes
    Route::post('/orders', [App\Http\Controllers\OrderController::class, 'Store']);

// stock management routes

    Route::get('/stocks', [App\Http\Controllers\Stock\StockController::class, 'index']);
    Route::post('/stocks/{product_id}', [App\Http\Controllers\Stock\StockController::class, 'store']);

});
