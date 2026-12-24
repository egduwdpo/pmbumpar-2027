<?php

use App\Http\Controllers\Api\NimController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/nim', [NimController::class, 'index']);
    Route::post('/nim', [NimController::class, 'store']);
});
