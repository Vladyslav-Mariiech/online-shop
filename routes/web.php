<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;               // публичный контроллер
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController; // админский контроллер
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Models\Category;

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

// Главная страница — лучше через контроллер, а не view напрямую
Route::get('/', [MainController::class, 'index'])->name('home');

// Статические страницы
Route::view('/about', 'index.about')->name('about');
Route::view('/contact', 'index.contact')->name('contact');

// Публичный вывод категорий
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// checkout
Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/order/thank-you', function () {
    return view('checkout.thank-you');
})->name('checkout.thankyou');

// Аутентификация (перенесено выше админских маршрутов)
Route::get('/secretRoom', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/secretRoom', [LoginController::class, 'login']);
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Админские маршруты с защитой авторизацией
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Главная админки
    Route::view('/', 'admin.index')->name('index');

    // CRUD для категорий в админке
    Route::resource('categories', AdminCategoryController::class);

    Route::resource('products', AdminProductController::class);

    Route::resource('orders', AdminOrderController::class);

    // Если нужны дополнительные админские маршруты, добавляйте их сюда
    // Route::resource('products', AdminProductController::class);
    // Route::resource('orders', AdminOrderController::class);
});

// Публичные ресурсы
Route::resource('orders', OrderController::class)->except('show');
Route::resource('products', ProductController::class)->only(['store']);
