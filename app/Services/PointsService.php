<?php

namespace App\Services;

use App\Models\MemberPoints;
use App\Models\StokvelsMember;

class PointsService
{
    /**
     * Award points to a member
     */
    public static function awardPoints(int $stokvelMemberId, int $points, string $reason = null): void
    {
        $memberPoints = MemberPoints::getOrCreateForMember($stokvelMemberId);
        $memberPoints->addPoints($points, $reason);
    }

    /**
     * Award points for contribution
     * 10 points per R100 contributed
     */
    public static function awardContributionPoints(int $stokvelMemberId, float $amount): int
    {
        $points = (int) floor($amount / 100) * 10;

        if ($points > 0) {
            self::awardPoints($stokvelMemberId, $points, 'Contribution');
        }

        return $points;
    }

    /**
     * Award points for event RSVP
     * 50 points for attending
     */
    public static function awardEventPoints(int $stokvelMemberId): int
    {
        $points = 50;
        self::awardPoints($stokvelMemberId, $points, 'Event RSVP');
        return $points;
    }

    /**
     * Award points for loan repayment
     * 20 points per on-time payment
     */
    public static function awardLoanPaymentPoints(int $stokvelMemberId): int
    {
        $points = 20;
        self::awardPoints($stokvelMemberId, $points, 'Loan Payment');
        return $points;
    }

    /**
     * Deduct points from member
     */
    public static function deductPoints(int $stokvelMemberId, int $points): bool
    {
        $memberPoints = MemberPoints::getOrCreateForMember($stokvelMemberId);
        return $memberPoints->deductPoints($points);
    }

    /**
     * Get member's points balance
     */
    public static function getBalance(int $stokvelMemberId): int
    {
        $memberPoints = MemberPoints::where('stokvel_member_id', $stokvelMemberId)->first();
        return $memberPoints ? $memberPoints->points : 0;
    }

    /**
     * Check if member has enough points
     */
    public static function hasEnoughPoints(int $stokvelMemberId, int $points): bool
    {
        return self::getBalance($stokvelMemberId) >= $points;
    }
}
