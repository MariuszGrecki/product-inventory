<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/products', [ProductController::class, 'store']);
Route::post('/products/{product}/stock-movements', [ProductController::class, 'storeStockMovement']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/sku/{product:sku}', [ProductController::class, 'show']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::patch('/products/{product}', [ProductController::class, 'update']);
Route::get('/products/stock-summary/{product}', [ProductController::class, 'stockSummary']);

