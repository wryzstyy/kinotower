<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\GenderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/genders', [GenderController::class, 'index']);
    Route::get('/countries', [CountryController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/films', [FilmController::class, 'index']);
    Route::get('/films/{film}', [FilmController::class, 'show'])->whereNumber('film');
    Route::get('/films/{film}/reviews', [FilmController::class, 'reviews'])->whereNumber('film');
});