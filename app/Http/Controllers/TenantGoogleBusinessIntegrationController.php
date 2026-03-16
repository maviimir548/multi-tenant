<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use App\Models\IntegrationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class TenantGoogleBusinessIntegrationController extends Controller
{
    public function connect(Request $request)
    {
        $setting = IntegrationSetting::query()->where('provider', 'google_business')->first();

        $clientId = null;
        $clientSecret = null;

        if ($setting?->client_id && $setting?->client_secret) {
            $clientId = Crypt::decryptString($setting->client_id);
            $clientSecret = Crypt::decryptString($setting->client_secret);
        } else {
            $clientId = config('services.google_business.client_id');
            $clientSecret = config('services.google_business.client_secret');
        }

        if (! $clientId || ! $clientSecret) {
            return redirect()->route('tenant.integrations.index')->with('error', 'Google Business integration is not configured. Add GOOGLE_BUSINESS_CLIENT_ID and GOOGLE_BUSINESS_CLIENT_SECRET in your .env (or configure them in settings).');
        }

        if (! config('app.url')) {
            return redirect()->route('tenant.integrations.index')->with('error', 'APP_URL is not configured. Set APP_URL=http://127.0.0.1:8000 for local OAuth callbacks.');
        }

        $state = [
            'tenant_id' => tenant('id'),
            'nonce' => Str::random(24),
        ];

        $centralCallbackPath = route('central.oauth.google.callback', [], false);
        $redirectUri = rtrim((string) config('app.url'), '/').$centralCallbackPath;

        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'scope' => 'https://www.googleapis.com/auth/business.manage',
            'state' => Crypt::encryptString(json_encode($state)),
            'include_granted_scopes' => 'true',
        ];

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query($params));
    }

    public function disconnect(Request $request)
    {
        Integration::query()->where('provider', 'google_business')->delete();

        return redirect()->back();
    }
}
