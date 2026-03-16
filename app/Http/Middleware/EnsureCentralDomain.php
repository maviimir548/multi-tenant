<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCentralDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $centralDomains = (array) config('tenancy.central_domains', []);

        if (! in_array($host, $centralDomains, true)) {
            return redirect()->route('tenant.login');
        }

        return $next($request);
    }
}
