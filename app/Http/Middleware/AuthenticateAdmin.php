<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    /*public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }*/
    // app/Http/Middleware/AuthenticateAdmin.php
public function handle(Request $request, Closure $next): Response
{
    // Check if user is authenticated as admin or staff
    if (!Auth::guard('admin')->check()) {
        // Try to authenticate as staff
        Auth::guard('admin')->setProvider('staff');
        
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
    }

    return $next($request);
}
}
