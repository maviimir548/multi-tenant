<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use App\Models\IntegrationSetting;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Stancl\Tenancy\Facades\Tenancy;

class CentralGoogleOAuthController extends Controller
{
    public function callback(Request $request)
    {
        $encryptedState = $request->string('state')->toString();
        $code = $request->string('code')->toString();

        if (! $encryptedState || ! $code) {
            abort(400, 'Invalid OAuth callback.');
        }

        $stateJson = Crypt::decryptString($encryptedState);
        $state = json_decode($stateJson, true);

        if (! is_array($state) || empty($state['tenant_id'])) {
            abort(400, 'Invalid OAuth state.');
        }

        $tenant = Tenant::query()->where('id', $state['tenant_id'])->firstOrFail();

        Tenancy::initialize($tenant);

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
            abort(500, 'Google Business integration is not configured.');
        }

        $redirectUri = route('central.oauth.google.callback');

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $redirectUri,
        ]);

        if (! $response->successful()) {
            abort(500, 'Failed to exchange OAuth code for token.');
        }

        $data = $response->json();

        Integration::query()->updateOrCreate(
            ['provider' => 'google_business'],
            [
                'status' => 'connected',
                'access_token' => isset($data['access_token']) ? Crypt::encryptString($data['access_token']) : null,
                'refresh_token' => isset($data['refresh_token']) ? Crypt::encryptString($data['refresh_token']) : null,
                'expires_at' => isset($data['expires_in']) ? now()->addSeconds((int) $data['expires_in']) : null,
                'meta' => [
                    'scope' => $data['scope'] ?? null,
                    'token_type' => $data['token_type'] ?? null,
                ],
            ]
        );

        $domain = $tenant->domains()->first()?->domain;

        if (! $domain) {
            abort(500, 'Tenant domain not found.');
        }

        return redirect()->away('http://'.$domain.':8000/integrations');
    }
}
