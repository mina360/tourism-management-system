<?php

use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Shared\AdController as SharedAdController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () {

    Route::post('/ad/add', [AdController::class, 'add']);
    Route::post('/ad/remove/{ad_id}', [AdController::class, 'remove']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/ad/view-all', [SharedAdController::class, 'viewAll']);
});
