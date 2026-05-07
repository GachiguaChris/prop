<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = app('currentTenantId');

        if (! $tenantId) {
            return response()->json(['success' => false, 'message' => 'Tenant context not found.'], 403);
        }

        return $next($request);
    }
}
