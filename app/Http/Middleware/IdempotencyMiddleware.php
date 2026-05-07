<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');

        if (! $key) {
            return $next($request);
        }

        $tenantId = app('currentTenantId');
        $userId   = $request->user()?->id ?? 'guest';
        $redisKey = "idempotency:{$tenantId}:{$userId}:{$key}";

        $cached = Redis::get($redisKey);
        if ($cached) {
            return response()->json(json_decode($cached, true));
        }

        $response = $next($request);

        Redis::setex($redisKey, 86400, $response->getContent());

        return $response;
    }
}
