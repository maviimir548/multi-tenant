<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use App\Models\Domain;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CentralTenantController extends Controller
{
    public function createPublic()
    {
        return Inertia::render('Central/CreateTenant', [
            'postUrl' => route('central.tenants.store', [], false),
        ]);
    }

    public function createAdmin()
    {
        return Inertia::render('Central/CreateTenant', [
            'postUrl' => route('central.admin.tenants.store', [], false),
        ]);
    }

    public function storePublic(Request $request)
    {
        $tenant = $this->createTenantFromRequest($request);

        CentralAuditLog::record($request, 'tenant.create_public', [
            'tenant_id' => $tenant->id,
        ]);

        $domain = $tenant->domains()->first()?->domain;

        if (! $domain) {
            abort(500, 'Tenant domain not found.');
        }

        $target = 'http://'.$domain.':8000/login';

        if ($request->header('X-Inertia')) {
            return Inertia::location($target);
        }

        return redirect()->away($target);
    }

    public function store(Request $request)
    {
        $tenant = $this->createTenantFromRequest($request);

        CentralAuditLog::record($request, 'tenant.create_admin', [
            'tenant_id' => $tenant->id,
        ]);
        return redirect()->route('central.admin.dashboard')->with('success', 'Workspace created.');
    }

    private function createTenantFromRequest(Request $request): Tenant
    {
        $validated = $request->validate([
            'subdomain' => ['required', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/i'],
        ]);

        $subdomain = strtolower($validated['subdomain']);
        $domain = $subdomain.'.127.0.0.1.nip.io';

        if (Domain::query()->where('domain', $domain)->exists()) {
            throw ValidationException::withMessages([
                'subdomain' => ['This subdomain is already taken.'],
            ]);
        }

        $tenant = Tenant::create();
        $tenant->domains()->create([
            'domain' => $domain,
        ]);

        return $tenant;
    }
}
