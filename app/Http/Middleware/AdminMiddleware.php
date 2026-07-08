<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If the user is logged in AND their is_admin column is 1, let them pass
    if (Auth::check() && Auth::user()->is_admin == 1) {
        return $next($request);
    }

    // Otherwise, kick them back to the homepage with a 403 Access Denied error
    abort(403, 'Unauthorized action. Admins only.');
    }
}
