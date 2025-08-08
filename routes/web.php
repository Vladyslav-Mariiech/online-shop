<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Auth\LogoutController;
Use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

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

Route::get('/', function () {
    return view('layouts.app');
});
Route::get('/categories', function () {
    return view('index.categories');
});
Route::get('/about', function () {
    return view('index.about');
});

Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/hello', function () {
    return view('layouts.app');
});
Route::resource('orders', OrderController::class, [
    'except' => ['show'],
]);
Route::resource('categories', CategoryController::class)->only(['store']);
Route::resource('products', ProductController::class)->only(['store']);

// Страница логина
Route::get('/secretRoom', [LoginController::class, 'showLoginForm'])->name('login');
// Обработка логина
Route::post('/secretRoom', [LoginController::class, 'login']);
// Логаут
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
