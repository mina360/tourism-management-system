<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingsController;

Route::prefix('settings')
    ->middleware(['auth:sanctum', 'can:create.users'])
    ->group(function () {
        Route::get('view-all-settings', [SettingsController::class, 'viewAllSettings']);
        Route::post('{setting_id}/edit-setting', [SettingsController::class, 'editSetting']);
    });
