<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController; 
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductInquiryController;
use App\Http\Controllers\Api\DashboardController;
use App\http\Controllers\Api\BlogCategoryController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\AboutContentController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\SiteTextController;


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

        Route::apiResource('inquiries', ProductInquiryController::class);
        
        Route::get('dashboard', [DashboardController::class,'index']);

        Route::apiResource('blog-categories', BlogCategoryController::class);
       
        Route::apiResource('blogs', BlogController::class);


        Route::get('content/about',           [ContentController::class, 'getAbout']);
        Route::put('content/about',           [ContentController::class, 'updateAbout']);
        Route::get('content/contact',         [ContentController::class, 'getContact']);
        Route::put('content/contact',         [ContentController::class, 'updateContact']);

        // Banner
        Route::apiResource('banners', BannerController::class);

        // Site texts
        Route::get('content/site-texts',      [SiteTextController::class, 'index']);
        Route::put('content/site-texts/{id}', [SiteTextController::class, 'update']);
    
    });

});
//clent
Route::get('/products', [ProductController::class, 'index']);
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);

Route::get('categories', [CategoryController::class, 'index']);
Route::get('brands', [BrandController::class, 'index']);
Route::get('products/{id}/related', [ProductController::class, 'related']);
Route::post('inquiries', [ProductInquiryController::class, 'store']);

Route::get('blogs', [BlogController::class, 'index']);
Route::get('blog-categories', [BlogCategoryController::class, 'index']);
Route::get('blogs/{id}', [BlogController::class, 'show']);
Route::get('/blogs/{id}/related', [BlogController::class, 'related']);
Route::get('/content/about',[ContentController::class,'getAbout']);
Route::get('/content/contact',[ContentController::class,'getContact']);
Route::get('/content/banners',[BannerController::class,'index']);