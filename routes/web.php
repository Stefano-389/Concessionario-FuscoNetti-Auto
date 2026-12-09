<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Middleware\AdminMiddleware;


// ROTTE PUBBLICHE

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/cars', [CarController::class, 'index'])
    ->name('cars.index');

Route::get('/cars/{id}', [CarController::class, 'show'])
    ->name('cars.show');


// AUTENTICAZIONE

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// AREA AMMINISTRATIVA PROTETTA

Route::middleware(AdminMiddleware::class)
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // ELENCO AUTOMOBILI
        Route::get('/cars', [AdminCarController::class, 'index'])
            ->name('cars.index');

        // FORM NUOVA AUTOMOBILE
        Route::get('/cars/create', [AdminCarController::class, 'create'])
            ->name('cars.create');

        // SALVATAGGIO AUTOMOBILE
        Route::post('/cars', [AdminCarController::class, 'store'])
            ->name('cars.store');

    });