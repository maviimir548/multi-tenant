<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class TenantGoogleBusinessSyncController extends Controller
{
    private function getIntegration(): Integration
    {
        $integration = Integration::query()->where('provider', 'google_business')->first();

        if (! $integration || $integration->status !== 'connected') {
            abort(400, 'Google Business is not connected.');
        }

        return $integration;
    }

    private function decrypt(?string $value): ?string
    {
        if (! $value) return null;

        return Crypt::decryptString($value);
    }

    private function ensureFreshAccessToken(Integration $integration): string
    {
        $accessToken = $this->decrypt($integration->access_token);
        $refreshToken = $this->decrypt($integration->refresh_token);

        if (! $accessToken) {
            abort(500, 'Missing access token. Reconnect Google Business.');
        }

        if (! $integration->expires_at || $integration->expires_at->isFuture()) {
            return $accessToken;
        }

        if (! $refreshToken) {
            return $accessToken;
        }

        $clientId = config('services.google_business.client_id');
        $clientSecret = config('services.google_business.client_secret');

        if (! $clientId || ! $clientSecret) {
            // Token refresh needs client credentials; if tenant DB keys exist, connect flow should provide them.
            // For now, fallback to existing access token.
            return $accessToken;
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful()) {
            return $accessToken;
        }

        $data = $response->json();

        if (! isset($data['access_token'])) {
            return $accessToken;
        }

        $integration->access_token = Crypt::encryptString($data['access_token']);
        $integration->expires_at = isset($data['expires_in']) ? now()->addSeconds((int) $data['expires_in']) : null;
        $integration->save();

        return (string) $data['access_token'];
    }

    public function syncLocations(Request $request)
    {
        $integration = $this->getIntegration();
        $token = $this->ensureFreshAccessToken($integration);

        // Account Management API: list accounts
        $accountsResponse = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusinessaccountmanagement.googleapis.com/v1/accounts');

        if (! $accountsResponse->successful()) {
            return redirect()->route('tenant.integrations.index')->with('error', 'Failed to fetch Google accounts. Ensure your Google project has Business Profile APIs enabled.');
        }

        $accounts = $accountsResponse->json('accounts') ?? [];
        $accountName = Arr::get($accounts, '0.name');

        if (! $accountName) {
            return redirect()->route('tenant.integrations.index')->with('error', 'No Google Business accounts found for this Google user.');
        }

        // Business Information API: list locations for first account
        $locationsResponse = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusinessbusinessinformation.googleapis.com/v1/'.$accountName.'/locations', [
                'readMask' => 'name,title,storefrontAddress,metadata,regularHours,languageCode,profile,serviceArea,websiteUri,phoneNumbers,labels',
                'pageSize' => 100,
            ]);

        if (! $locationsResponse->successful()) {
            return redirect()->route('tenant.integrations.index')->with('error', 'Failed to fetch Google locations.');
        }

        $googleLocations = $locationsResponse->json('locations') ?? [];

        $created = 0;
        foreach ($googleLocations as $gl) {
            $title = (string) ($gl['title'] ?? 'Google Location');
            $addr = $gl['storefrontAddress'] ?? [];

            $addressLines = $addr['addressLines'] ?? [];
            $line1 = $addressLines[0] ?? null;
            $line2 = $addressLines[1] ?? null;

            $location = Location::query()->firstOrCreate(
                ['name' => $title],
                [
                    'timezone' => 'UTC',
                    'address_line_1' => $line1,
                    'address_line_2' => $line2,
                    'city' => $addr['locality'] ?? null,
                    'state' => $addr['administrativeArea'] ?? null,
                    'postal_code' => $addr['postalCode'] ?? null,
                    'country' => $addr['regionCode'] ?? null,
                ]
            );

            if ($location->wasRecentlyCreated) {
                $created++;
            }
        }

        $meta = $integration->meta ?? [];
        $meta['account_name'] = $accountName;
        $meta['last_locations_sync_at'] = now()->toISOString();
        $integration->meta = $meta;
        $integration->save();

        return redirect()->route('tenant.integrations.index')->with('success', "Locations synced. Created {$created} new location(s). ");
    }

    public function importReviews(Request $request)
    {
        $integration = $this->getIntegration();
        $token = $this->ensureFreshAccessToken($integration);

        $accountName = $integration->meta['account_name'] ?? null;

        if (! $accountName) {
            return redirect()->route('tenant.integrations.index')->with('error', 'Please run Locations Sync first.');
        }

        // NOTE: Google review APIs vary by API availability and account type.
        // We keep this scaffold: it attempts the classic v4 endpoint and fails gracefully.
        $response = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusiness.googleapis.com/v4/'.$accountName.'/locations/-/reviews');

        if (! $response->successful()) {
            return redirect()->route('tenant.integrations.index')->with('error', 'Review import endpoint failed. Your Google project may need additional APIs enabled, or the account may not allow API review access.');
        }

        $meta = $integration->meta ?? [];
        $meta['last_reviews_import_at'] = now()->toISOString();
        $integration->meta = $meta;
        $integration->save();

        return redirect()->route('tenant.integrations.index')->with('success', 'Reviews import completed (scaffold).');
    }
}
