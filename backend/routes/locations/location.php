<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AddressController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Shared\ViewLocationController;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () {

    Route::post('/location/add', [LocationController::class, 'add']);
    Route::post('/location/edit/{location_id}', [LocationController::class, 'edit']);
    Route::post('/location/delete/{location_id}', [LocationController::class, 'delete']);

    Route::post('/address/add', [AddressController::class, 'add']);
    Route::post('/address/edit/{address_id}', [AddressController::class, 'edit']);
    Route::post('/address/delete/{address_id}', [AddressController::class, 'delete']);
});


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/locations/view-all', [ViewLocationController::class, 'viewLocations']);
    Route::get('/addresses/view-all', [ViewLocationController::class, 'viewAddresses']);

    Route::get('/addresses/{address_id}', [ViewLocationController::class, 'viewAddress']);
    Route::get('/locations/{location_id}', [ViewLocationController::class, 'viewLocation']);
});

