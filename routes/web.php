<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {

    Route::get('/about', [AboutController::class, 'index'])->name('about');

    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers');
    Route::get('/trainers/{id}', [TrainerController::class, 'show'])->name('trainers.show');

    Route::get('/trainers/create', [TrainerController::class, 'create'])->name('trainers.create');
    Route::post('/trainers', [TrainerController::class, 'store'])->name('trainers.store');

    Route::get('/trainers/{id}/edit', [TrainerController::class, 'edit'])->name('trainers.edit');
    Route::put('/trainers/{id}', [TrainerController::class, 'update'])->name('trainers.update');
    
    Route::delete('/trainers/{id}', [TrainerController::class, 'destroy'])->name('trainers.destroy');
});
