<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTenantPaidPlan
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = function_exists('tenant') ? tenant() : null;

        if (! $tenant) {
            abort(500, 'Tenancy is not initialized.');
        }

        $plan = (string) ($tenant->plan ?? 'free');
        $status = (string) ($tenant->subscription_status ?? 'active');

        if ($status !== 'active') {
            return redirect()->route('tenant.integrations.index')->with('error', 'Subscription is not active.');
        }

        if ($plan === 'free') {
            return redirect()->route('tenant.integrations.index')->with('error', 'This feature requires a paid plan.');
        }

        return $next($request);
    }
}
