<?php

use App\Http\Controllers\Admin\HotelController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () { //* Admin
    Route::post('/hotels/add', [HotelController::class, 'add']);
    Route::post('/hotels/edit/{hotel_id}', [HotelController::class, 'edit']);
    Route::post('/hotels/delete/{hotel_id}', [HotelController::class, 'delete']);
});

Route::middleware(['auth:sanctum'])->group(function () { //* all roles
    Route::get('/hotels/all-hotels', [HotelController::class, 'viewAllHotels']);
    Route::get('/hotels/{hotel_id}', [HotelController::class, 'viewHotelDetails']);

    Route::get('/hotel/{hotel_id}/rooms', [HotelController::class, 'getHotelRooms']);
});
