<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\GenderController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserRatingController;
use App\Http\Controllers\Api\UserReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // открытые эндпоинты
    Route::get('/genders', [GenderController::class, 'index']);
    Route::get('/countries', [CountryController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/films', [FilmController::class, 'index']);
    Route::get('/films/{film}', [FilmController::class, 'show'])->whereNumber('film');
    Route::get('/films/{film}/reviews', [FilmController::class, 'reviews'])->whereNumber('film');

    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/signin', [AuthController::class, 'signin']);

    // закрытые эндпоинты
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/signout', [AuthController::class, 'signout']);

        Route::get('/users/{user}', [UserController::class, 'show'])->whereNumber('user');
        Route::put('/users', [UserController::class, 'update']);
        Route::delete('/users', [UserController::class, 'destroy']);

        Route::prefix('users/{user}')->whereNumber(['user', 'id'])->group(function () {
            Route::get('/reviews', [UserReviewController::class, 'index']);
            Route::post('/reviews', [UserReviewController::class, 'store']);
            Route::delete('/reviews/{id}', [UserReviewController::class, 'destroy']);

            Route::get('/ratings', [UserRatingController::class, 'index']);
            Route::post('/ratings', [UserRatingController::class, 'store']);
            Route::delete('/ratings/{id}', [UserRatingController::class, 'destroy']);
        });
    });
}); 