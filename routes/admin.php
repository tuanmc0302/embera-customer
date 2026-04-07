<?php

use App\Presentation\Http\Controllers\Backend\Auth\LoginController;
use App\Presentation\Http\Controllers\Backend\Auth\LogoutController;
use App\Presentation\Http\Controllers\Backend\Auth\ShowLoginController;
use App\Presentation\Http\Controllers\Backend\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', ShowLoginController::class)->name('login');
        Route::post('/login', LoginController::class)->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::post('/logout', LogoutController::class)->name('logout');
    });
});
