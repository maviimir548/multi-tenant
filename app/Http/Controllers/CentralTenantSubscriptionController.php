<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CentralTenantSubscriptionController extends Controller
{
    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', Rule::in(['free', 'pro'])],
            'subscription_status' => ['required', 'string', Rule::in(['active', 'past_due', 'canceled'])],
        ]);

        $tenant->update([
            'plan' => $validated['plan'],
            'subscription_status' => $validated['subscription_status'],
        ]);

        CentralAuditLog::record($request, 'tenant.subscription.update', [
            'tenant_id' => $tenant->id,
            'plan' => $tenant->plan,
            'subscription_status' => $tenant->subscription_status,
        ]);

        return redirect()->back()->with('success', 'Subscription updated.');
    }
}
