<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CentralTenantController;
use App\Http\Controllers\CentralGoogleOAuthController;
use App\Http\Controllers\CentralAuthController;
use App\Http\Controllers\CentralDashboardController;
use App\Http\Controllers\CentralPasswordResetController;
use App\Http\Controllers\CentralProfileController;
use App\Http\Controllers\CentralTenantMaintenanceController;
use App\Http\Controllers\CentralTenantDetailsController;
use App\Http\Controllers\CentralAuditLogController;
use App\Http\Controllers\CentralUserManagementController;
use App\Http\Controllers\CentralTenantSubscriptionController;
use App\Http\Controllers\CentralPlanController;
use App\Http\Controllers\CentralBillingSettingsController;

Route::get('/', [CentralTenantController::class, 'createPublic'])->name('central.home');
Route::post('/tenants', [CentralTenantController::class, 'storePublic'])->name('central.tenants.store');

Route::get('/admin/login', [CentralAuthController::class, 'showLogin'])->name('central.admin.login');
Route::post('/admin/login', [CentralAuthController::class, 'login'])->name('central.admin.login.store');
Route::post('/admin/logout', [CentralAuthController::class, 'logout'])->name('central.admin.logout');

Route::get('/admin/forgot-password', [CentralPasswordResetController::class, 'request'])->name('central.admin.password.request');
Route::post('/admin/forgot-password', [CentralPasswordResetController::class, 'email'])->name('central.admin.password.email');
Route::get('/admin/reset-password/{token}', [CentralPasswordResetController::class, 'reset'])->name('central.admin.password.reset');
Route::post('/admin/reset-password', [CentralPasswordResetController::class, 'update'])->name('central.admin.password.update');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [CentralDashboardController::class, 'index'])->name('central.admin.dashboard');
    Route::get('/admin/tenants/{tenant}', [CentralTenantDetailsController::class, 'show'])->name('central.admin.tenants.show');
    Route::get('/admin/profile', [CentralProfileController::class, 'edit'])->name('central.admin.profile');
    Route::put('/admin/profile', [CentralProfileController::class, 'update'])->name('central.admin.profile.update');
    Route::get('/admin/tenants/create', [CentralTenantController::class, 'createAdmin'])->name('central.admin.tenants.create');

    Route::post('/admin/tenants', [CentralTenantController::class, 'store'])->name('central.admin.tenants.store');

    Route::middleware('central.admin')->group(function () {
        Route::get('/admin/audit', [CentralAuditLogController::class, 'index'])->name('central.admin.audit.index');

        Route::get('/admin/plans', [CentralPlanController::class, 'index'])->name('central.admin.plans.index');
        Route::get('/admin/plans/create', [CentralPlanController::class, 'create'])->name('central.admin.plans.create');
        Route::post('/admin/plans', [CentralPlanController::class, 'store'])->name('central.admin.plans.store');
        Route::get('/admin/plans/{plan}/edit', [CentralPlanController::class, 'edit'])->name('central.admin.plans.edit');
        Route::put('/admin/plans/{plan}', [CentralPlanController::class, 'update'])->name('central.admin.plans.update');

        Route::get('/admin/billing/settings', [CentralBillingSettingsController::class, 'edit'])->name('central.admin.billing.settings');
        Route::put('/admin/billing/settings', [CentralBillingSettingsController::class, 'update'])->name('central.admin.billing.settings.update');

        Route::get('/admin/users', [CentralUserManagementController::class, 'index'])->name('central.admin.users.index');
        Route::get('/admin/users/create', [CentralUserManagementController::class, 'create'])->name('central.admin.users.create');
        Route::post('/admin/users', [CentralUserManagementController::class, 'store'])->name('central.admin.users.store');
        Route::put('/admin/users/{user}/role', [CentralUserManagementController::class, 'updateRole'])->name('central.admin.users.role.update');
        Route::delete('/admin/users/{user}', [CentralUserManagementController::class, 'deactivate'])->name('central.admin.users.deactivate');
        Route::post('/admin/users/{userId}/restore', [CentralUserManagementController::class, 'reactivate'])->name('central.admin.users.reactivate');

        Route::put('/admin/tenants/{tenant}/subscription', [CentralTenantSubscriptionController::class, 'update'])->name('central.admin.tenants.subscription.update');

        Route::post('/admin/tenants/{tenant}/ensure-db', [CentralTenantMaintenanceController::class, 'ensureDb'])->name('central.admin.tenants.ensure_db');
        Route::post('/admin/tenants/{tenant}/migrate', [CentralTenantMaintenanceController::class, 'migrate'])->name('central.admin.tenants.migrate');
        Route::post('/admin/tenants/{tenant}/archive', [CentralTenantMaintenanceController::class, 'archive'])->name('central.admin.tenants.archive');
        Route::delete('/admin/tenants/{tenant}', [CentralTenantMaintenanceController::class, 'destroy'])->name('central.admin.tenants.destroy');
    });
});

Route::get('/oauth/google/callback', [CentralGoogleOAuthController::class, 'callback'])->name('central.oauth.google.callback');

Route::get('/central/health', function () {
    return response()->json([
        'ok' => true,
        'scope' => 'central',
    ]);
});
