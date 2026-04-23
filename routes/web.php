<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RolePermissionController;
use Illuminate\Support\Facades\Route;



Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('admin', [AuthController::class, 'login'])->name('admin.login');

Route::group(['prefix' => 'account', 'middleware' => ['auth']], function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard.index');
    Route::get('change-password', [DashboardController::class, 'changePassword'])->name('changePassword');
    Route::post('change-password', [DashboardController::class, 'updatePassword'])->name('changePassword.update');

    Route::group(['middleware' => 'checkPermission'], function () {

        Route::group(['prefix' => 'roles', 'as' => 'roles.'], function () {
            Route::get('/', [RolePermissionController::class, 'index'])->name('index');
            Route::post('/', [RolePermissionController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [RolePermissionController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RolePermissionController::class, 'update'])->name('update');
            Route::delete('/{id}', [RolePermissionController::class, 'destroy'])->name('destroy');
        });
    });
});
