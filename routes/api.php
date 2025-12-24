<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return view('welcome');
});


Route::get('/test', [App\Http\Controllers\PostApiController::class, 'index']);

Route::prefix('api/v1')->group(function () {
    Route::get('/', [App\Http\Controllers\PostApiController::class, 'index']);

    Route::get('/test', function () {
        return response()->json(['message' => 'API v1']);
    });

    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Admin API']);
        });
    });
});
