<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\NoteController;
use App\Http\Controllers\Api\V1\AccountVaultController;
use App\Http\Controllers\Api\V1\DeploymentLogController;
use App\Http\Controllers\Api\V1\VehicleController;

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Auth Routes
    |--------------------------------------------------------------------------
    */

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | Protected Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        /*
        |--------------------------------------------------------------------------
        | Tasks
        |--------------------------------------------------------------------------
        */

        Route::apiResource('tasks', TaskController::class);

        /*
        |--------------------------------------------------------------------------
        | Notes
        |--------------------------------------------------------------------------
        */

        Route::apiResource('notes', NoteController::class);

        /*
        |--------------------------------------------------------------------------
        | Account Vault
        |--------------------------------------------------------------------------
        */

        Route::apiResource('account-vaults', AccountVaultController::class);

        /*
        |--------------------------------------------------------------------------
        | Deployment Logs
        |--------------------------------------------------------------------------
        */

        Route::apiResource('deployment-logs', DeploymentLogController::class);

        /*
        |--------------------------------------------------------------------------
        | Vehicles
        |--------------------------------------------------------------------------
        */

        Route::apiResource('vehicles', VehicleController::class);
    });
});
