<?php

use App\Http\Controllers\CreateAccountController;
use App\Http\Controllers\CurrentProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogOutController;
use Illuminate\Support\Facades\Route;

Route::post('/register', CreateAccountController::class);
Route::post('/login', LoginController::class);

Route::middleware('auth:sanctum')
    ->group(static function () {
        Route::delete('/logout', LogOutController::class);
        Route::get('/user', CurrentProfileController::class);
    });
