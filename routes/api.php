<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\LegalCaseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes - Authentication
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Dashboard / Statistics
    Route::get('/dashboard/statistics', [LegalCaseController::class, 'statistics']);

    // Legal Cases
    Route::apiResource('cases', LegalCaseController::class)
        ->parameters(['cases' => 'legalCase']);

    // Clients
    Route::apiResource('clients', ClientController::class);

    // Hearings
    Route::get('/hearings/upcoming', [HearingController::class, 'upcoming']);
    Route::get('/hearings/today', [HearingController::class, 'today']);
    Route::apiResource('hearings', HearingController::class);
});
