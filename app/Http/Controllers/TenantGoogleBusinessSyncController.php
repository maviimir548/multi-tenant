<?php

namespace App\Http\Controllers;

use App\Services\TenantGoogleBusinessSyncService;
use Illuminate\Http\Request;

class TenantGoogleBusinessSyncController extends Controller
{
    public function syncLocations(Request $request)
    {
        $service = app(TenantGoogleBusinessSyncService::class);

        try {
            $result = $service->syncLocations();
        } catch (\Throwable $e) {
            return redirect()->route('tenant.integrations.index')->with('error', $e->getMessage());
        }

        return redirect()->route('tenant.integrations.index')->with(
            'success',
            "Locations synced. Created {$result['created']} and updated {$result['updated']} location(s)."
        );
    }

    public function importReviews(Request $request)
    {
        $service = app(TenantGoogleBusinessSyncService::class);

        try {
            $result = $service->importReviews();
        } catch (\Throwable $e) {
            return redirect()->route('tenant.integrations.index')->with('error', $e->getMessage());
        }

        return redirect()->route('tenant.integrations.index')->with(
            'success',
            "Reviews imported: {$result['imported']}. Skipped: {$result['skipped']}."
        );
    }
}
