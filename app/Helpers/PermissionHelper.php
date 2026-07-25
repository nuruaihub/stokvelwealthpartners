<?php

namespace App\Helpers;

use App\Models\StokvelsMember;
use App\Models\User;

class PermissionHelper
{
    /**
     * Check if user is a leader in their active stokvel
     */
    public static function isLeader(?User $user = null): bool
    {
        $membership = self::getActiveMembership($user);
        return $membership && $membership->role === 'leader';
    }

    /**
     * Get user's active stokvel membership based on session context
     */
    public static function getActiveMembership(?User $user = null): ?StokvelsMember
    {
        $user = $user ?? auth()->user();

        if (!$user) {
            return null;
        }

        $activeStokvelId = session('active_stokvel_id');

        if ($activeStokvelId) {
            $membership = StokvelsMember::where('user_id', $user->id)
                ->where('stokvel_id', $activeStokvelId)
                ->where('is_active', true)
                ->first();

            if ($membership) {
                return $membership;
            }
        }

        // Fallback to first active membership
        $membership = StokvelsMember::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if ($membership) {
            session(['active_stokvel_id' => $membership->stokvel_id]);
        }

        return $membership;
    }

    /**
     * Check if user can record contributions
     */
    public static function canRecordContribution(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can record loans (direct creation)
     */
    public static function canRecordLoan(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can request a loan
     */
    public static function canRequestLoan(?User $user = null): bool
    {
        // All active members can request loans
        return self::getActiveMembership($user) !== null;
    }

    /**
     * Check if user can approve/reject loan requests
     */
    public static function canManageLoanRequests(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can add members
     */
    public static function canAddMember(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can manage resources
     */
    public static function canManageResources(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can manage events
     */
    public static function canManageEvents(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can manage vouchers
     */
    public static function canManageVouchers(?User $user = null): bool
    {
        return self::isLeader($user);
    }

    /**
     * Check if user can post activities
     */
    public static function canPostActivity(?User $user = null): bool
    {
        // All active members can post activities
        return self::getActiveMembership($user) !== null;
    }

    /**
     * Get user's role in their active stokvel
     */
    public static function getUserRole(?User $user = null): ?string
    {
        $membership = self::getActiveMembership($user);
        return $membership?->role;
    }
}
