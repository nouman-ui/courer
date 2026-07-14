<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If logged in user is an admin, let them proceed
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Send unassigned accounts back to their base dashboard node
        return redirect()->route('dashboard')->with('error', 'Access Denied: Administrative Clearance Required.');
    }
}
