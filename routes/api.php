<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ReviewParserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/link', [LinkController::class, 'index']);
    Route::post('/link', [LinkController::class, 'store']);

    Route::get('/reviews', [ReviewParserController::class, 'getAllFeedback']);
    Route::get('/overall-rating', [ReviewParserController::class, 'getOverallRating']);
});
