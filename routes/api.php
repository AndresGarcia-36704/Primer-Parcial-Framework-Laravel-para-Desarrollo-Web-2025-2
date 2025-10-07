<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/test', function () {
    return response()->json(['status' => true, 'message' => 'API is working']);
});

Route::get('categories/active', [CategoryController::class, 'categoryWithProducts']);

Route::apiResource('products', ProductController::class);
Route::apiResource('categories', CategoryController::class);

