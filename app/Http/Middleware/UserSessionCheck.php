<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class UserSessionCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $userSession = Session::get('user');
        
        if (!empty($userSession)) {

            $isUserActive = isUserLoggedIn('status');

            if (!$isUserActive) {
                Session::forget('user');
                return redirect(route('homePage'));        
            }

            return $next($request); 
        }

        return redirect(route('homePage'));

    }
}
