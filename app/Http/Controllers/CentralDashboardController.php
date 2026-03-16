<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Inertia\Inertia;

class CentralDashboardController extends Controller
{
    public function index()
    {
        $tenants = Tenant::query()
            ->with('domains')
            ->latest('created_at')
            ->get()
            ->map(function (Tenant $tenant) {
                return [
                    'id' => $tenant->id,
                    'created_at' => optional($tenant->created_at)->toISOString(),
                    'archived_at' => optional($tenant->archived_at)->toISOString(),
                    'domains' => $tenant->domains->pluck('domain')->values(),
                ];
            });

        return Inertia::render('Central/Dashboard', [
            'tenants' => $tenants,
        ]);
    }
}
