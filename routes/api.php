<?php

use App\Http\Controllers\api\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/list-users', [UserController::class, 'getData'])->name('list-users');
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});