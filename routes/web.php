<?php

use App\Http\Controllers\Api\MathSessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Math2Controller;
use App\Http\Controllers\StatisticController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web & SPA Main Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [Math2Controller::class, 'index'])->name('math2');

// Legacy statistics redirects
Route::get('/statistic', fn () => redirect()->route('math2', ['stats' => 1]));
Route::get('/statistics', fn () => redirect()->route('math2', ['stats' => 1]))->name('statistics');

/*
|--------------------------------------------------------------------------
| Authentication Routes (AJAX)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| API Endpoints
|--------------------------------------------------------------------------
*/
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/statistics', [StatisticController::class, 'apiIndex'])->name('statistics');

    Route::prefix('sessions')->name('sessions.')->group(function () {
        Route::post('/save', [MathSessionController::class, 'store'])->name('save');
        Route::delete('/clear', [MathSessionController::class, 'clearHistory'])->name('clear');
    });
});
