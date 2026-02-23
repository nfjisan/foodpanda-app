<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SSOController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'showLogin'])->name('home');

Route::get('/sso-login', [SSOController::class, 'login'])->name('sso.login');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
