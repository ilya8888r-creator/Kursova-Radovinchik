<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\CartController;

// Головна сторінка, доступна лише для авторизованих користувачів
Route::get('/', [GameController::class, 'showGames_ind'])->middleware('auth')->name('home');

// Маршрути для реєстрації користувачів
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Маршрути для входу користувачів
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Інформаційні сторінки, доступні лише для авторизованих користувачів
Route::get('/about', function () {
    return view('games.about');
})->middleware('auth');

Route::get('/contact', function () {
    return view('games.contact');
})->middleware('auth');

// Сторінка кошика, доступна лише для авторизованих користувачів
Route::get('/cart', function () {
    return view('cart');
})->middleware(['auth'])->name('cart');

// Група маршрутів для кошика, доступних лише для авторизованих користувачів
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
});

// Додавання товару до кошика
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');

// Видалення товару з кошика
Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');

// Маршрути для перегляду ігор, доступні лише для авторизованих користувачів
Route::get('/games', [GameController::class, 'showGames'])->name('games.catalog')->middleware('auth');
Route::get('/games/{id}', [GameController::class, 'showGames_sh'])->name('games.show')->middleware('auth');

// Пошук ігор, доступний лише для авторизованих користувачів
Route::get('/search', [GameController::class, 'search'])->name('games.search')->middleware('auth');

// Пропозиції для пошуку
Route::get('/search-suggestions', [GameController::class, 'suggestions'])->name('games.suggestions');

// Адміністративні маршрути, доступні лише для адміністраторів
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/create', [AdminController::class, 'create'])->name('create');
    Route::post('/store', [AdminController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');
});
