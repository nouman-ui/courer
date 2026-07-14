<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
{
    // Agar user login nahi hai YA role 'admin' nahi hai
    if (auth()->check() && auth()->user()->role == 'admin') {
        return $next($request);
    }
    abort(403, 'Unauthorized access.'); // 404 ki jagah 403 milna chahiye
}
}
