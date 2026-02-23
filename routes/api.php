<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\SearchHistoryController;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth routes
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);

        // Search history routes
        Route::prefix('search-history')->group(function () {
            Route::get('/', [SearchHistoryController::class, 'index']);
            Route::post('/', [SearchHistoryController::class, 'store']);
            Route::get('/{id}', [SearchHistoryController::class, 'show']);
            Route::delete('/{id}', [SearchHistoryController::class, 'destroy']);
            Route::post('/bulk-delete', [SearchHistoryController::class, 'bulkDestroy']);
            Route::delete('/clear-all', [SearchHistoryController::class, 'clearAll']);
        });
    });
});