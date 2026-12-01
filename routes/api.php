<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\GenderController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/genders', [GenderController::class, 'index']);
    Route::get('/countries', [CountryController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);
});