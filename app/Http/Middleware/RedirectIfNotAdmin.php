<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $guard = 'admin'): Response
    {
        // Check authentication and admin status
        if (!Auth::guard($guard)->check()) {
            // Clear any existing admin session (security measure)
            Auth::guard($guard)->logout();
            
            // Redirect with intended URL (so they return after login)
            return redirect()->route('admin.login')
                ->with('error', 'Administrator credentials required')
                ->with('intended', $request->fullUrl());
        }

        // Verify the authenticated user is actually an admin
        $user = Auth::guard($guard)->user();
        
        if (!method_exists($user, 'isAdmin') || !$user->isAdmin()) {
            Auth::guard($guard)->logout();
            abort(403, 'Insufficient privileges');
        }

        // Security headers for admin routes
        $response = $next($request);
        
        return $response->header('X-Admin-Access', 'true')
                       ->header('X-Frame-Options', 'DENY');
    }
}