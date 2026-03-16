<?php

namespace App\Http\Controllers;

use App\Models\IntegrationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Inertia\Inertia;

class TenantIntegrationSettingsController extends Controller
{
    public function index(Request $request)
    {
        $setting = IntegrationSetting::query()->where('provider', 'google_business')->first();

        return Inertia::render('Tenant/Integrations/Settings', [
            'googleConfigured' => (bool) ($setting?->client_id && $setting?->client_secret),
        ]);
    }

    public function storeGoogle(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string', 'max:2048'],
            'client_secret' => ['required', 'string', 'max:2048'],
        ]);

        IntegrationSetting::query()->updateOrCreate(
            ['provider' => 'google_business'],
            [
                'client_id' => Crypt::encryptString($validated['client_id']),
                'client_secret' => Crypt::encryptString($validated['client_secret']),
            ]
        );

        return redirect()->route('tenant.integrations.settings')->with('success', 'Google Business keys saved.');
    }
}
