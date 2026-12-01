<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/preview/login', 'auth.login');
Route::view('/preview/admin', 'admin.home');