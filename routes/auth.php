<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'user' => $request->user()
    ]);
});
// Public routes
Route::post('/register', AuthController::register);
Route::post('/login', AuthController::login);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', AuthController::logout);
    Route::get('/user', function () {
        return response()->json(['user' => auth()->user()]);
    });
});