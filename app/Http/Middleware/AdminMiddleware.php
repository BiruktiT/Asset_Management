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
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this page.');
        }

        // Check if user has admin role using direct comparison
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return redirect()->route('home')
                ->with('error', 'You do not have administrator privileges.');
        }

        return $next($request);
    }
}