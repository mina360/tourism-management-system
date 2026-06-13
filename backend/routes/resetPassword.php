<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ResetPasswordController;


Route::controller(ResetPasswordController::class)->prefix('user/password')->group(function () {
    Route::post('/forgot-password', 'forgotPassword');
    Route::post('/verify-forgot-password-code', 'verifyCode');
    Route::post('/reset-password', 'resetPassword')->middleware(['throttle:5,1', 'auth:sanctum', 'ability:reset-password']);
});
