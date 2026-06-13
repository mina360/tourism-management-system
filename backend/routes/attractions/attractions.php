<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AttractionController;
use App\Http\Controllers\Shared\ViewAttractionController;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () {

    Route::post('/attraction/add', [AttractionController::class, 'add']);
    Route::post('/attraction/edit/{attraction_id}', [AttractionController::class, 'edit']);
    Route::post('/attraction/delete/{attraction_id}', [AttractionController::class, 'delete']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/attractions/view-all', [ViewAttractionController::class, 'viewAttractions']);
    Route::get('/attractions/{attraction_id}', [ViewAttractionController::class, 'viewAttraction']);
});
