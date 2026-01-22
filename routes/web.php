<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookAssignmentController;
use App\Http\Controllers\UserDashboardController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', fn () => view('dashboard.admin'))
        ->name('admin.dashboard');

    Route::get('/assign-book', [BookAssignmentController::class, 'create'])
        ->name('admin.books.assign.form');

    Route::post('/assign-book', [BookAssignmentController::class, 'assign'])
        ->name('admin.books.assign');

    Route::resource('/books', BookController::class)->names('admin.books');
});

Route::middleware(['auth','role:user'])->prefix('user')->group(function () {

     Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');
});
