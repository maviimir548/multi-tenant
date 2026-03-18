<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Tenant;
use App\Models\Location;
use App\Models\Review;
use App\Services\TenantGoogleBusinessSyncService;
use Stancl\Tenancy\Facades\Tenancy;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tenant:create {domain}', function () {
    $domain = (string) $this->argument('domain');

    $tenant = Tenant::create();
    $tenant->domains()->create([
        'domain' => $domain,
    ]);

    $this->info($tenant->id);
})->purpose('Create a tenant and attach a domain');

Artisan::command('tenant:google-sync {tenantId?} {--locations} {--reviews}', function () {
    $tenantId = $this->argument('tenantId');
    $doLocations = (bool) $this->option('locations');
    $doReviews = (bool) $this->option('reviews');

    if (! $doLocations && ! $doReviews) {
        $doLocations = true;
        $doReviews = true;
    }

    $tenants = $tenantId ? Tenant::query()->where('id', $tenantId)->get() : Tenant::query()->get();

    foreach ($tenants as $tenant) {
        $this->line('Tenant: '.$tenant->id);

        try {
            Tenancy::initialize($tenant);
            $service = app(TenantGoogleBusinessSyncService::class);

            if ($doLocations) {
                $result = $service->syncLocations();
                $this->info("Locations: created {$result['created']}, updated {$result['updated']}");
            }

            if ($doReviews) {
                $result = $service->importReviews();
                $this->info("Reviews: imported {$result['imported']}, skipped {$result['skipped']}");
            }
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
        } finally {
            Tenancy::end();
        }
    }
})->purpose('Sync Google Business locations/reviews for one tenant (or all tenants)');

Artisan::command('tenant:ensure-db {tenantId?}', function () {
    $tenantId = $this->argument('tenantId');

    $tenants = $tenantId ? Tenant::query()->where('id', $tenantId)->get() : Tenant::query()->get();

    foreach ($tenants as $tenant) {
        $name = $tenant->database()->getName();

        if (! $tenant->database()->manager()->databaseExists($name)) {
            $this->warn("Creating missing tenant DB: {$name}");
            $tenant->database()->manager()->createDatabase($tenant);
        } else {
            $this->line("OK: {$name}");
        }
    }
})->purpose('Create missing tenant databases for existing tenants');

Artisan::command('tenant:demo-data', function () {
    $location = Location::create([
        'name' => 'Demo Location',
        'timezone' => 'UTC',
    ]);

    $review = Review::create([
        'location_id' => $location->id,
        'platform' => 'google',
        'external_review_id' => (string) \Illuminate\Support\Str::uuid(),
        'author_name' => 'Alex',
        'rating' => 5,
        'content' => 'Great service. Quick and friendly.',
        'reviewed_at' => now(),
    ]);

    $this->info((string) $review->id);
})->purpose('Create demo data (location + one review) in the current tenant DB');
