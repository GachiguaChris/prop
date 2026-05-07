<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantFromUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $request->user()?->tenant_id;

        // Rebind each request so the closure always returns the current value
        app()->bind('currentTenantId', fn() => $tenantId);

        return $next($request);
    }
}
