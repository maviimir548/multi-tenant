<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TenantIntegrationsController extends Controller
{
    public function index(Request $request)
    {
        $google = Integration::query()->where('provider', 'google_business')->first();

        return Inertia::render('Tenant/Integrations/Index', [
            'subscription' => [
                'plan' => (string) (tenant('plan') ?? 'free'),
                'status' => (string) (tenant('subscription_status') ?? 'active'),
            ],
            'google' => [
                'connected' => (bool) ($google && $google->status === 'connected'),
                'last_locations_sync_at' => $google?->meta['last_locations_sync_at'] ?? null,
                'last_reviews_import_at' => $google?->meta['last_reviews_import_at'] ?? null,
            ],
        ]);
    }
}
