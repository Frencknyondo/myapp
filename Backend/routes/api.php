<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Handle CORS preflight requests
Route::options('/{any}', function (Request $request) {
    return response()->json([], 200);
})->where('any', '.*');

// Public routes for authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::options('/register', [AuthController::class, 'preflight']);
Route::options('/login', [AuthController::class, 'preflight']);

// Admin routes
Route::post('/admin/login', [AdminController::class, 'login']);
Route::options('/admin/login', [AdminController::class, 'preflight']);

// Protected admin routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/users', [AdminController::class, 'users']);
});
