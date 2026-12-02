<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * System-to-system authentication: the caller must send "Authorization: Bearer <ASSET_API_KEY>".
 */
class ApiKeyAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = (string) config('asset_api.key');
        $given = (string) $request->bearerToken();

        if ($key === '' || ! hash_equals($key, $given)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
