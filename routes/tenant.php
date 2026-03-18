<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewReplyController;
use App\Http\Controllers\ReviewReplySuggestionController;
use App\Http\Controllers\TenantAuthController;
use App\Http\Controllers\TenantDashboardController;
use App\Http\Controllers\TenantIntegrationsController;
use App\Http\Controllers\TenantIntegrationSettingsController;
use App\Http\Controllers\TenantGoogleBusinessIntegrationController;
use App\Http\Controllers\TenantGoogleBusinessSyncController;
use App\Http\Controllers\TenantReviewController;
use App\Http\Controllers\TenantReviewReplySuggestionController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::middleware([
    PreventAccessFromCentralDomains::class,
    InitializeTenancyByDomain::class,
])->group(function () {
    Route::middleware('web')->group(function () {
        Route::get('/', function () {
            if (auth()->check()) {
                return redirect()->route('tenant.dashboard');
            }

            return redirect()->route('tenant.login');
        });

        Route::get('/login', [TenantAuthController::class, 'showLogin'])->name('tenant.login');
        Route::post('/login', [TenantAuthController::class, 'login'])->name('tenant.login.store');

        Route::get('/register', [TenantAuthController::class, 'showRegister'])->name('tenant.register');
        Route::post('/register', [TenantAuthController::class, 'register'])->name('tenant.register.store');

        Route::post('/logout', [TenantAuthController::class, 'logout'])->middleware('auth')->name('tenant.logout');

        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->middleware('auth')->name('tenant.dashboard');

        Route::get('/integrations', [TenantIntegrationsController::class, 'index'])->middleware('auth')->name('tenant.integrations.index');
        Route::get('/integrations/settings', [TenantIntegrationSettingsController::class, 'index'])->middleware('auth')->name('tenant.integrations.settings');
        Route::post('/integrations/settings/google', [TenantIntegrationSettingsController::class, 'storeGoogle'])->middleware('auth')->name('tenant.integrations.settings.google.store');
        Route::get('/integrations/google-business/connect', [TenantGoogleBusinessIntegrationController::class, 'connect'])->middleware('auth')->name('tenant.integrations.google_business.connect');
        Route::post('/integrations/google-business/disconnect', [TenantGoogleBusinessIntegrationController::class, 'disconnect'])->middleware('auth')->name('tenant.integrations.google_business.disconnect');
        Route::post('/integrations/google-business/sync-locations', [TenantGoogleBusinessSyncController::class, 'syncLocations'])->middleware(['auth', 'tenant.paid'])->name('tenant.integrations.google_business.sync_locations');
        Route::post('/integrations/google-business/import-reviews', [TenantGoogleBusinessSyncController::class, 'importReviews'])->middleware(['auth', 'tenant.paid'])->name('tenant.integrations.google_business.import_reviews');

        Route::get('/reviews', [TenantReviewController::class, 'index'])->middleware('auth')->name('tenant.reviews.index');
        Route::get('/reviews/{review}', [TenantReviewController::class, 'show'])->middleware('auth')->name('tenant.reviews.show');
        Route::post('/reviews/{review}/reply-suggestion', [TenantReviewReplySuggestionController::class, 'store'])->middleware('auth')->name('tenant.reviews.reply_suggestion');
    });

    Route::get('/health', function () {
        return response()->json([
            'ok' => true,
            'scope' => 'tenant',
            'tenant_id' => tenant('id'),
        ]);
    });

    Route::prefix('api')->group(function () {
        Route::apiResource('locations', LocationController::class);
        Route::get('reviews', [ReviewController::class, 'index']);
        Route::get('reviews/{review}', [ReviewController::class, 'show']);
        Route::post('reviews/{review}/reply-suggestion', [ReviewReplySuggestionController::class, 'store']);
        Route::post('reviews/{review}/replies', [ReviewReplyController::class, 'store']);
        Route::patch('reviews/{review}/replies/{reply}', [ReviewReplyController::class, 'update']);
    });
});
