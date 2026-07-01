<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController; 
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CustomerController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/products', [ProductController::class, 'index']);


//admin
Route::prefix('auth')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/register', [AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/admin/me', [AuthController::class, 'me']);

        Route::post('/admin/logout', [AuthController::class, 'logout']);
        
        Route::PUT('/admin/change-password', [AuthController::class, 'changePassword']);
        
         Route::put('admin/profile', [AuthController::class, 'updateProfile']);
   
        Route::apiResource('users', UserController::class);

        Route::apiResource('categories', CategoryController::class);
        
        Route::apiResource('brands', BrandController::class);

        Route::apiResource('products', ProductController::class);

    });

});
//clent
Route::get('/products', [ProductController::class, 'index']);
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);

Route::get('categories', [CategoryController::class, 'index']);
Route::get('brands', [BrandController::class, 'index']);
