<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TwoFactorController;

/*
|--------------------------------------------------------------------------
| Home / Login Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('user.home');
    // return view('admin.admin');
})->name('login');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

/*
|--------------------------------------------------------------------------
| Register
|--------------------------------------------------------------------------
*/

Route::get('/register', [RegisterController::class, 'showForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.submit');

/*
|--------------------------------------------------------------------------
| 2FA Routes
|--------------------------------------------------------------------------
*/

Route::get('/2fa/verify', [TwoFactorController::class, 'show'])
    ->name('2fa.verify');

Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])
    ->name('2fa.verify.submit');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // 2FA Setup
    Route::get('/2fa/setup', [TwoFactorController::class, 'setup'])
        ->name('2fa.setup');

    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])
        ->name('2fa.enable');

    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])
        ->name('2fa.disable');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return 'Login Success';
    })->name('dashboard');

    // Profile
    Route::get('/profile', function () {
        return view('User.profile');
    })->name('profile');
});