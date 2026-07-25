<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberPoints extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_member_id',
        'points',
        'total_earned',
        'total_spent',
    ];

    protected $casts = [
        'points' => 'integer',
        'total_earned' => 'integer',
        'total_spent' => 'integer',
    ];

    /**
     * Get the stokvel member
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }

    /**
     * Add points to member
     */
    public function addPoints(int $amount, string $reason = null): void
    {
        $this->increment('points', $amount);
        $this->increment('total_earned', $amount);
    }

    /**
     * Deduct points from member
     */
    public function deductPoints(int $amount): bool
    {
        if ($this->points < $amount) {
            return false;
        }

        $this->decrement('points', $amount);
        $this->increment('total_spent', $amount);

        return true;
    }

    /**
     * Check if member has enough points
     */
    public function hasEnoughPoints(int $amount): bool
    {
        return $this->points >= $amount;
    }

    /**
     * Get or create points record for member
     */
    public static function getOrCreateForMember(int $stokvelMemberId): self
    {
        return self::firstOrCreate(
            ['stokvel_member_id' => $stokvelMemberId],
            ['points' => 0, 'total_earned' => 0, 'total_spent' => 0]
        );
    }
}
