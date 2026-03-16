<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\CentralAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

class CentralTenantMaintenanceController extends Controller
{
    public function ensureDb(Request $request, Tenant $tenant)
    {
        $database = $tenant->database()->getName();

        if (! $tenant->database()->manager()->databaseExists($database)) {
            $tenant->database()->manager()->createDatabase($tenant);
        }

        CentralAuditLog::record($request, 'tenant.ensure_db', [
            'tenant_id' => $tenant->id,
            'database' => $database,
        ]);

        return redirect()->back()->with('success', 'Tenant database is ready.');
    }

    public function migrate(Request $request, Tenant $tenant)
    {
        $database = $tenant->database()->getName();

        if (! $tenant->database()->manager()->databaseExists($database)) {
            $tenant->database()->manager()->createDatabase($tenant);
        }

        Artisan::call('tenants:migrate', [
            '--tenants' => [$tenant->id],
        ]);

        CentralAuditLog::record($request, 'tenant.migrate', [
            'tenant_id' => $tenant->id,
            'database' => $database,
        ]);

        return redirect()->back()->with('success', 'Tenant migrations executed.');
    }

    public function archive(Request $request, Tenant $tenant)
    {
        $tenant->update([
            'archived_at' => Carbon::now(),
        ]);

        CentralAuditLog::record($request, 'tenant.archive', [
            'tenant_id' => $tenant->id,
        ]);

        return redirect()->back()->with('success', 'Tenant archived.');
    }

    public function destroy(Request $request, Tenant $tenant)
    {
        $database = $tenant->database()->getName();

        $confirm = (string) $request->input('confirm', '');
        $expected = 'delete:' . $tenant->id;
        if ($confirm !== $expected) {
            CentralAuditLog::record($request, 'tenant.delete.denied', [
                'tenant_id' => $tenant->id,
                'database' => $database,
                'expected' => $expected,
                'provided' => $confirm,
            ]);

            return redirect()->back()->with('error', 'Delete confirmation mismatch.');
        }

        foreach ($tenant->domains as $domain) {
            $domain->delete();
        }

        $tenant->delete();

        CentralAuditLog::record($request, 'tenant.delete', [
            'tenant_id' => $tenant->id,
            'database' => $database,
        ]);

        return redirect()->back()->with('success', 'Tenant deleted.');
    }
}
