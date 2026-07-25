<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\PermissionHelper;
use Inertia\Inertia;

class EnsurePublicStokvelApproved
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Bypass check for superadmins
        if ($user->is_superadmin || $user->email === 'superadmin@stokvelwealthpartners.com') {
            return $next($request);
        }

        $membership = PermissionHelper::getActiveMembership($user);

        if ($membership && $membership->stokvel) {
            $stokvel = $membership->stokvel;

            // If stokvel is public and its status is pending_approval or rejected
            if ($stokvel->is_public && in_array($stokvel->public_status, ['pending_approval', 'rejected'])) {
                // Allow user to visit waiting-confirmation route or logout
                if ($request->routeIs('stokvels.waiting-confirmation') || $request->routeIs('logout')) {
                    return $next($request);
                }

                return redirect()->route('stokvels.waiting-confirmation');
            }
        }

        return $next($request);
    }
}
