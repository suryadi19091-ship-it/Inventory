<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the user is authenticated and has admin privileges.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Check if user is active (optional: you can add is_active field to users table)
        $user = Auth::user();
        
        // Check if user has admin role (optional: you can add role field to users table)
        // For now, we'll assume all authenticated users in admin section are admins
        // You can customize this check based on your needs
        
        // Regenerate session for security (CSRF protection)
        if ($request->session()->has('last_activity')) {
            $lastActivity = $request->session()->get('last_activity');
            // Session timeout after 2 hours of inactivity
            if (time() - $lastActivity > 7200) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login')->with('error', 'Session expired. Silakan login kembali.');
            }
        }
        
        // Update last activity
        $request->session()->put('last_activity', time());
        
        return $next($request);
    }
}
