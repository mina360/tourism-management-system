<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\ResendVerificationCodeController;
use Illuminate\Http\Request;


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/refresh-token', [AuthController::class, 'refreshToken']);

Route::post('/verify-email', [VerifyEmailController::class, 'verify']);
Route::post('/resend-verification-code', [ResendVerificationCodeController::class, 'resendVerificationCode'])
    ->middleware('throttle:2,5');

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('logout', [AuthController::class, 'logout']);
});
