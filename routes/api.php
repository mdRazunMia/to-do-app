<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoController;

// Sanctum-protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('todos', TodoController::class);
});

// Public route for testing (optional)
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working', 'time' => now()]);
});
