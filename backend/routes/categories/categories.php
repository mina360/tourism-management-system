<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Shared\ViewCategoryController;

Route::middleware(['auth:sanctum', 'can:create.users'])->group(function () {

    Route::post('/category/add', [CategoryController::class, 'add']);
    Route::post('/category/edit/{category_id}', [CategoryController::class, 'edit']);
    Route::post('/category/delete/{category_id}', [CategoryController::class, 'delete']);

    Route::post('/type/add', [TypeController::class, 'add']);
    Route::post('/type/delete/{type_id}', [TypeController::class, 'delete']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/categories/view-all', [ViewCategoryController::class, 'viewCategories']);
    Route::get('/categories/{cat_id}', [ViewCategoryController::class, 'viewCategory']);

    Route::get('/types/{type_id}', [TypeController::class, 'viewType']);
    Route::get('/type/view-all', [TypeController::class, 'viewAll']);
});
