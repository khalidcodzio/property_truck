<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\RedirectModel;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Log;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Get the current requested URL path (excluding domain)
        $currentPath = $request->path();

        // Check if there's a matching redirect in the database
        $redirect = RedirectModel::where('oldUrl', $currentPath)->first();

        // If a match is found, perform a 301 redirect
        if ($redirect) {
            Log::info("Redirecting: {$currentPath} -> {$redirect->newUrl}");
            return redirect($redirect->newUrl, 301);
        }

        // Otherwise, continue with the request
        return $next($request);
    }
}
