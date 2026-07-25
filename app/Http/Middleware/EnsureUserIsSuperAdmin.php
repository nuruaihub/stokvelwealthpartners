<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || (!$user->is_superadmin && $user->email !== 'superadmin@stokvelwealthpartners.com')) {
            abort(403, 'Unauthorized. Super Admin access required.');
        }

        return $next($request);
    }
}
