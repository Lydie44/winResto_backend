<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Waiter\AuthController;
use App\Http\Controllers\Api\Waiter\OrderController;
use App\Http\Controllers\Api\Waiter\DishController;
use App\Http\Controllers\Api\Waiter\TableController;
use App\Http\Controllers\Api\Waiter\CategoryController;

// Routes publiques (authentification)
Route::prefix('waiter')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

// Routes protégées
Route::prefix('waiter')->middleware('auth:sanctum')->group(function () {
    Route::get('tables', [TableController::class, 'index']);
    Route::get('tables/{id}', [TableController::class, 'show']);
    Route::post('tables/{id}/status', [TableController::class, 'updateStatus']);
    
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{id}/dishes', [CategoryController::class, 'getDishes']);
    
    Route::get('dishes', [DishController::class, 'index']);
    Route::get('dishes/{id}', [DishController::class, 'show']);
    
    Route::get('orders', [OrderController::class, 'index']);
    Route::get('orders/{id}', [OrderController::class, 'show']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::post('orders/{id}/items', [OrderController::class, 'addItem']);
    Route::delete('orders/{orderId}/items/{itemId}', [OrderController::class, 'removeItem']);
    
    Route::get('stats', [OrderController::class, 'stats']);
});