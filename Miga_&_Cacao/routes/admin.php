<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Support\AdminPermissions;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('permission:'.AdminPermissions::DASHBOARD_VIEW)
        ->name('dashboard');

    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:'.AdminPermissions::ROLES_VIEW)
        ->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:'.AdminPermissions::ROLES_CREATE)
        ->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:'.AdminPermissions::ROLES_CREATE)
        ->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:'.AdminPermissions::ROLES_EDIT)
        ->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:'.AdminPermissions::ROLES_EDIT)
        ->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:'.AdminPermissions::ROLES_DELETE)
        ->name('roles.destroy');

    Route::get('/permisos', [PermissionController::class, 'index'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_VIEW)
        ->name('permissions.index');
    Route::get('/permisos/create', [PermissionController::class, 'create'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_CREATE)
        ->name('permissions.create');
    Route::post('/permisos', [PermissionController::class, 'store'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_CREATE)
        ->name('permissions.store');
    Route::get('/permisos/{permission}/edit', [PermissionController::class, 'edit'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_EDIT)
        ->name('permissions.edit');
    Route::put('/permisos/{permission}', [PermissionController::class, 'update'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_EDIT)
        ->name('permissions.update');
    Route::delete('/permisos/{permission}', [PermissionController::class, 'destroy'])
        ->middleware('permission:'.AdminPermissions::PERMISSIONS_DELETE)
        ->name('permissions.destroy');

    Route::get('/usuarios', [UserController::class, 'index'])
        ->middleware('permission:'.AdminPermissions::USERS_VIEW)
        ->name('users.index');
    Route::get('/usuarios/create', [UserController::class, 'create'])
        ->middleware('permission:'.AdminPermissions::USERS_CREATE)
        ->name('users.create');
    Route::post('/usuarios', [UserController::class, 'store'])
        ->middleware('permission:'.AdminPermissions::USERS_CREATE)
        ->name('users.store');
    Route::get('/usuarios/{user}/edit', [UserController::class, 'edit'])
        ->middleware('permission:'.AdminPermissions::USERS_EDIT)
        ->name('users.edit');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])
        ->middleware('permission:'.AdminPermissions::USERS_EDIT)
        ->name('users.update');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:'.AdminPermissions::USERS_DELETE)
        ->name('users.destroy');
});
