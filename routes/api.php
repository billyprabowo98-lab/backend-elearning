<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return new \App\Http\Resources\UserResource($request->user());
    });

    // Test routes for role middleware
    Route::get('/admin-dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Admin Dashboard.'
        ]);
    })->middleware('role:admin');

    Route::get('/guru-dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Guru Dashboard.'
        ]);
    })->middleware('role:guru');

    Route::get('/siswa-dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Siswa Dashboard.'
        ]);
    })->middleware('role:siswa');
});
