<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        $host = $request->getHost();
        $centralDomains = (array) config('tenancy.central_domains', []);

        if (in_array($host, $centralDomains, true)) {
            return route('central.admin.login');
        }

        return route('tenant.login');
    }
}
