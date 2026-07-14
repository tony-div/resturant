<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureManagerUser;
use App\Http\Middleware\EnsureStaffUser;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware('auth:sanctum', EnsureStaffUser::class);
    Route::get('/your-account', [UserController::class, 'getPersonalAccount'])->middleware('auth:sanctum');
    Route::post('/', [UserController::class, 'store']);
    Route::post('/login', [UserController::class, 'login']);
});

Route::prefix('dishes')->group(function () {
    Route::get('/', [DishController::class, 'index']);
    Route::get('/{dish}', [DishController::class, 'show']);
    Route::post('/', [DishController::class, 'store'])->middleware(['auth:sanctum', EnsureManagerUser::class]);
    Route::put('/{dish}', [DishController::class, 'update'])->middleware(['auth:sanctum', EnsureManagerUser::class]);
    Route::delete('/{dish}', [DishController::class, 'destroy'])->middleware(['auth:sanctum', EnsureManagerUser::class]);
});
