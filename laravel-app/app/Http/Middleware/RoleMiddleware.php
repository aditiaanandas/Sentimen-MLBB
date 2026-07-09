<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If the user does not have the required role
        if (Auth::user()->role !== $role) {
            // If they are a regular user trying to access admin area, redirect to user history
            if ($role === 'admin') {
                return redirect()->route('history.index')->with('warning', 'Anda tidak memiliki hak akses ke halaman admin.');
            }
            
            // Otherwise, redirect to home/dashboard
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
