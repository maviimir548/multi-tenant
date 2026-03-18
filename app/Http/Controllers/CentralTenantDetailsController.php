<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CentralTenantDetailsController extends Controller
{
    public function show(Request $request, Tenant $tenant)
    {
        $tenant->load('domains');

        $dbName = $tenant->database()->getName();
        $dbExists = $tenant->database()->manager()->databaseExists($dbName);

        return Inertia::render('Central/TenantDetails', [
            'tenant' => [
                'id' => $tenant->id,
                'created_at' => optional($tenant->created_at)->toISOString(),
                'archived_at' => optional($tenant->archived_at)->toISOString(),
                'plan' => $tenant->plan,
                'subscription_status' => $tenant->subscription_status,
                'domains' => $tenant->domains->pluck('domain')->values(),
                'db' => [
                    'name' => $dbName,
                    'exists' => $dbExists,
                ],
            ],
        ]);
    }
}
