<?php

use App\Http\Controllers\Admin\CodigoQrController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroQrController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/registro-qr/{token}', [RegistroQrController::class, 'mostrarFormulario'])
    ->name('registro.qr');

Route::post('/registro-qr/{token}', [RegistroQrController::class, 'registrar'])
    ->name('registro.qr.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/codigos-qr', [CodigoQrController::class, 'index'])
        ->name('codigos_qr.index');

    Route::post('/codigos-qr/generar', [CodigoQrController::class, 'generar'])
        ->name('codigos_qr.generar');
});
