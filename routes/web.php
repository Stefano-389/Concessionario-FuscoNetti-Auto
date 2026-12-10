<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\CarImageController;
use App\Http\Middleware\AdminMiddleware;

// ROTTE PUBBLICHE
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{id}', [CarController::class, 'show'])->name('cars.show');
Route::get('/cars/{id}/photo/{photo}', [CarController::class, 'photo'])
    ->where('photo', 'cover|[0-9]+')->name('cars.photo');

// AUTENTICAZIONE
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// AREA AMMINISTRATIVA PROTETTA
Route::middleware(AdminMiddleware::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // AUTOMOBILI
    Route::get('/cars', [AdminCarController::class, 'index'])->name('cars.index');
    Route::get('/cars/create', [AdminCarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [AdminCarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{id}/preview', [AdminCarController::class, 'show'])->name('cars.preview');
    Route::get('/cars/{id}/edit', [AdminCarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{id}', [AdminCarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{id}', [AdminCarController::class, 'destroy'])->name('cars.destroy');

    // FOTOGRAFIE
    Route::get('/cars/{id}/photos', [CarImageController::class, 'index'])->name('cars.photos');
    Route::post('/cars/{id}/photos', [CarImageController::class, 'store'])->name('cars.photos.store');
    Route::put('/cars/{id}/photos/order', [CarImageController::class, 'reorder'])->name('cars.photos.reorder');
    Route::delete('/cars/{id}/photos/{photo}', [CarImageController::class, 'destroy'])
        ->where('photo', 'cover|[0-9]+')->name('cars.photos.destroy');
});