<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::controller(UserController::class)->group(function(){
    Route::get('/','index');
    Route::get('/register','register');
    Route::get('/login','login')->name('login');
    Route::post('/create','create');
    Route::post('/checkLogin','checkLogin');
    Route::get('/logout','logout');
});
Route::middleware('auth')->group(function(){
    Route::get('/admin',[UserController::class,'admin']);
});
