
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminItemController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\AdminStatisticsController;

// Головна сторінка
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Каталог курсів
Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');

Route::get('/items/{item}', [ItemController::class, 'show'])
    ->name('items.show');

// Реєстрація та вхід
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

});

// Вихід
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Особистий кабінет та заявки
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::post('/items/{item}/apply', [ApplicationController::class, 'store'])
        ->name('applications.store');

    Route::delete('/items/{item}/application', [ApplicationController::class, 'destroy'])
        ->name('applications.destroy');

});

// Адміністративна панель
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])
            ->name('index');

        Route::resource('items', AdminItemController::class)
            ->except(['index', 'show']);
Route::get('/applications', [AdminApplicationController::class, 'index'])
    ->name('applications.index');
    Route::get('/statistics', [AdminStatisticsController::class, 'index'])
    ->name('statistics');
    });
