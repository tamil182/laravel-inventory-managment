<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!session()->has('loginId')) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }

        // For user-specific routes, check if user is accessing their own data
        if ($request->route('userId')) {
            if (session('loginId') != $request->route('userId')) {
                // Log unauthorized access attempt
                if (class_exists('\App\Models\AuditLog')) {
                    \App\Models\AuditLog::create([
                        'register_id' => session('loginId'),
                        'action' => 'Attempted unauthorized access to user dashboard: ' . $request->route('userId'),
                        'ip_address' => $request->ip(),
                    ]);
                }
                abort(403, 'Unauthorized access to user dashboard.');
            }
        }

        return $next($request);
    }
}