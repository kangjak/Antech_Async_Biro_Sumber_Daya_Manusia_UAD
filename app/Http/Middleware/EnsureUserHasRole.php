<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            abort(403, 'Unauthorized');
        }

        if (!$request->user()->is_active) {
            abort(403, 'Account is inactive');
        }

        if (empty($roles)) {
            return $next($request);
        }

        if (!in_array($request->user()->role_name, $roles)) {
            abort(403, 'Insufficient permissions');
        }

        return $next($request);
    }
}
