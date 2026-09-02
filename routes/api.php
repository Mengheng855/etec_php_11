<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Brands\BrandController;
use App\Http\Controllers\Categories\CategoryController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\User\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
});
Route::middleware(['auth:api','admin'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/users','user');
    });
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/categories','category');
        Route::post('/add-category','createCategory');
        Route::post('/update-category/{id}','updateCategory');
        Route::delete('/delete-category/{id}','deleteCategory');
    });
    Route::controller(BrandController::class)->group(function () {
        Route::get('/brands','brand');
        Route::post('/add-brand','createBrand');
        Route::post('/update-brand/{id}','updateBrand');
        Route::delete('/delete-brand/{id}','deleteBrand');
    });
    Route::controller(ProductController::class)->group(function () {
        Route::get('/products','product');
        Route::post('/add-product','createProduct');
        Route::post('/update-product/{id}','updateProduct');
        Route::delete('/delete-product/{id}','deleteProduct');
    });
});
