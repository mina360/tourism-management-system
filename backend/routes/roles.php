<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RolePermissionController;

Route::prefix('roles-permissions')
    ->middleware(['auth:sanctum', 'can:create.users'])
    ->group(function () {
        Route::get('roles', [RolePermissionController::class, 'indexRoles']);
        Route::post('roles/create', [RolePermissionController::class, 'createRole']);
        Route::post('roles/assign/{user_id}', [RolePermissionController::class, 'assignRole']);

        Route::get('permissions', [RolePermissionController::class, 'indexPermissions']);
        Route::post('permissions/create', [RolePermissionController::class, 'createPermission']);
        Route::post('permissions/assign', [RolePermissionController::class, 'assignPermissionToRole']);
        Route::post('permissions/remove', [RolePermissionController::class, 'removePermissionFromRole']);   
    });
