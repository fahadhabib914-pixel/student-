<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// 3-Page Animated Website (Home, About, Features) with Register & Login in Navbar
Route::get('/', fn() => view('landing'))->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('authorize.user')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('check.admin')->group(function () {
        Route::get('/students-trash', [StudentController::class, 'trash'])->name('students.trash');
        Route::post('/students-trash/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
        Route::delete('/students-trash/{id}/force-delete', [StudentController::class, 'forceDelete'])->name('students.forceDelete');
        Route::resource('students', StudentController::class);
    });
});