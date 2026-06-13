<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Shared\UserController;

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/view-all-tourists', [UserController::class, 'getAllTourists']);
    Route::get('/view-all-admins', [UserController::class, 'getAllAdmins'])->can('admins.view');
    Route::get('/view-all-guiders', [UserController::class, 'getAllGuiders']);
    Route::get('/view-guider/{guider_id}', [UserController::class, 'getGuider']);

    Route::get('/view-all-users', [UserController::class, 'getAllUsers'])->can('create.users');

    Route::post('/delete-user/{user_id}', [UsersController::class, 'deleteUser']);

    Route::get('/view-user-profile/{user_id}', [UsersController::class, 'viewUserProfile']);
});
