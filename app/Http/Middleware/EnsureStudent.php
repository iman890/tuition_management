<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allow access only for logged-in student users.
 */
class EnsureStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->isStudent()) {
            return redirect()->route('login')
                ->with('error', 'Please login as student to access this page.');
        }

        return $next($request);
    }
}
