<?php

namespace App\Services;

use App\Models\Integration;
use App\Models\IntegrationSetting;
use App\Models\Location;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class TenantGoogleBusinessSyncService
{
    private function decrypt(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        return Crypt::decryptString($value);
    }

    /**
     * @return array{client_id: string|null, client_secret: string|null}
     */
    private function getClientCredentials(): array
    {
        $setting = IntegrationSetting::query()->where('provider', 'google_business')->first();

        if ($setting?->client_id && $setting?->client_secret) {
            return [
                'client_id' => Crypt::decryptString($setting->client_id),
                'client_secret' => Crypt::decryptString($setting->client_secret),
            ];
        }

        return [
            'client_id' => config('services.google_business.client_id'),
            'client_secret' => config('services.google_business.client_secret'),
        ];
    }

    public function getConnectedIntegration(): Integration
    {
        $integration = Integration::query()->where('provider', 'google_business')->first();

        if (! $integration || $integration->status !== 'connected') {
            abort(400, 'Google Business is not connected.');
        }

        return $integration;
    }

    public function ensureFreshAccessToken(Integration $integration): string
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

        $creds = $this->getClientCredentials();
        $clientId = $creds['client_id'];
        $clientSecret = $creds['client_secret'];

        if (! $clientId || ! $clientSecret) {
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

    /**
     * @return array{created:int, updated:int, account_name:string|null}
     */
    public function syncLocations(): array
    {
        $integration = $this->getConnectedIntegration();
        $token = $this->ensureFreshAccessToken($integration);

        $accountsResponse = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusinessaccountmanagement.googleapis.com/v1/accounts');

        if (! $accountsResponse->successful()) {
            abort(500, 'Failed to fetch Google accounts.');
        }

        $accounts = $accountsResponse->json('accounts') ?? [];
        $accountName = Arr::get($accounts, '0.name');

        if (! $accountName) {
            abort(400, 'No Google Business accounts found for this Google user.');
        }

        $locationsResponse = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusinessbusinessinformation.googleapis.com/v1/'.$accountName.'/locations', [
                'readMask' => 'name,title,storefrontAddress',
                'pageSize' => 100,
            ]);

        if (! $locationsResponse->successful()) {
            abort(500, 'Failed to fetch Google locations.');
        }

        $googleLocations = $locationsResponse->json('locations') ?? [];

        $created = 0;
        $updated = 0;

        foreach ($googleLocations as $gl) {
            $externalId = (string) ($gl['name'] ?? '');
            $title = (string) ($gl['title'] ?? 'Google Location');
            $addr = $gl['storefrontAddress'] ?? [];

            $addressLines = $addr['addressLines'] ?? [];
            $line1 = $addressLines[0] ?? null;
            $line2 = $addressLines[1] ?? null;

            if (! $externalId) {
                continue;
            }

            $location = Location::query()->updateOrCreate(
                ['external_location_id' => $externalId],
                [
                    'name' => $title,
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
            } else {
                $updated++;
            }
        }

        $meta = $integration->meta ?? [];
        $meta['account_name'] = $accountName;
        $meta['last_locations_sync_at'] = now()->toISOString();
        $integration->meta = $meta;
        $integration->save();

        return [
            'created' => $created,
            'updated' => $updated,
            'account_name' => $accountName,
        ];
    }

    private function mapStarRating(?string $starRating): ?int
    {
        if (! $starRating) {
            return null;
        }

        $map = [
            'ONE' => 1,
            'TWO' => 2,
            'THREE' => 3,
            'FOUR' => 4,
            'FIVE' => 5,
        ];

        return $map[strtoupper($starRating)] ?? null;
    }

    /**
     * @return array{imported:int, skipped:int}
     */
    public function importReviews(): array
    {
        $integration = $this->getConnectedIntegration();
        $token = $this->ensureFreshAccessToken($integration);

        $accountName = $integration->meta['account_name'] ?? null;

        if (! $accountName) {
            abort(400, 'Please run Locations Sync first.');
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->get('https://mybusiness.googleapis.com/v4/'.$accountName.'/locations/-/reviews');

        if (! $response->successful()) {
            abort(500, 'Review import endpoint failed.');
        }

        $reviews = $response->json('reviews') ?? [];

        $imported = 0;
        $skipped = 0;

        foreach ($reviews as $r) {
            $externalReviewId = (string) ($r['reviewId'] ?? $r['name'] ?? '');
            $externalLocationId = (string) ($r['locationName'] ?? $r['location'] ?? '');

            if (! $externalReviewId || ! $externalLocationId) {
                $skipped++;
                continue;
            }

            $location = Location::query()->where('external_location_id', $externalLocationId)->first();

            if (! $location) {
                $skipped++;
                continue;
            }

            $authorName = Arr::get($r, 'reviewer.displayName') ?? Arr::get($r, 'reviewer.name');
            $rating = $this->mapStarRating(Arr::get($r, 'starRating'));
            $comment = Arr::get($r, 'comment');

            $reviewedAt = Arr::get($r, 'createTime');
            $reviewedAt = $reviewedAt ? Carbon::parse($reviewedAt) : null;

            $replyCreateTime = Arr::get($r, 'reviewReply.createTime');
            $repliedAt = $replyCreateTime ? Carbon::parse($replyCreateTime) : null;

            Review::query()->updateOrCreate(
                [
                    'platform' => 'google',
                    'external_review_id' => $externalReviewId,
                ],
                [
                    'location_id' => $location->id,
                    'author_name' => is_string($authorName) ? $authorName : null,
                    'rating' => $rating,
                    'content' => is_string($comment) ? $comment : null,
                    'reviewed_at' => $reviewedAt,
                    'replied_at' => $repliedAt,
                ]
            );

            $imported++;
        }

        $meta = $integration->meta ?? [];
        $meta['last_reviews_import_at'] = now()->toISOString();
        $integration->meta = $meta;
        $integration->save();

        return [
            'imported' => $imported,
            'skipped' => $skipped,
        ];
    }
}
