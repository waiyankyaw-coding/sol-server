<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Auth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->guard('api')->check()) {
            return response()->json([
                'message' => 'Unauthorized',
                'success' => false
            ], 401);
        }

        return $next($request);
    }
}
