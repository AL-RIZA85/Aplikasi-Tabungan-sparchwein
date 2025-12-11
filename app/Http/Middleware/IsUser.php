<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has role 'user'
        if (Auth::check() && Auth::user()->role == 'user') {
            return $next($request);
        }

        // Redirect to login or show error if not authorized
        return redirect()->route('auth')->with('error', 'You do not have user access.');
    }
}
