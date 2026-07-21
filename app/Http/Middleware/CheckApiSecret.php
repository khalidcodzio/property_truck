<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $secretKey = env('API_SECRET_KEY'); // Get secret key from .env
        $requestKey = $request->header('X-API-KEY'); // Get key from request header

        if (!$requestKey || $requestKey !== $secretKey) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}