<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryFilmController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

Route::middleware('auth:admin')->group(function () {
    Route::view('/', 'admin.home')->name('admin.home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::resource('countries', CountryController::class)
        ->except('show')
        ->names('admin.countries');

    Route::resource('categories', CategoryController::class)
        ->except('show')
        ->names('admin.categories');

    Route::resource('films', FilmController::class)
        ->except('show')
        ->names('admin.films');

    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->names('admin.films.categories');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::patch('/users/{user}/restore', [UserController::class, 'restore'])
        ->withTrashed()
        ->name('admin.users.restore');
});