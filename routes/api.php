<?php

use Illuminate\Support\Facades\Route;

Route::post('/register', \App\Http\Controllers\CreateAccountController::class);
Route::post('/login', \App\Http\Controllers\LoginController::class);

Route::middleware('auth:sanctum')
    ->group(static function () {
        Route::post('/logout', \App\Http\Controllers\LogOutController::class);
        Route::get('/user', \App\Http\Controllers\CurrentProfileController::class);
    });
