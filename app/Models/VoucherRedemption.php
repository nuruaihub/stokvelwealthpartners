<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VoucherRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_id',
        'stokvel_member_id',
        'points_used',
        'voucher_code',
        'status',
        'redeemed_at',
        'expires_at',
    ];

    protected $casts = [
        'redeemed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the voucher
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * Get the stokvel member
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }

    /**
     * Generate unique voucher code
     */
    public static function generateVoucherCode(): string
    {
        do {
            $code = strtoupper(Str::random(4) . '-' . Str::random(4) . '-' . Str::random(4));
        } while (self::where('voucher_code', $code)->exists());

        return $code;
    }

    /**
     * Mark voucher as used
     */
    public function markAsUsed(): void
    {
        $this->update([
            'status' => 'Used',
            'redeemed_at' => now(),
        ]);
    }

    /**
     * Check if voucher is expired
     */
    public function isExpired(): bool
    {
        if ($this->status === 'Expired') {
            return true;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            $this->update(['status' => 'Expired']);
            return true;
        }

        return false;
    }

    /**
     * Get formatted expiry date
     */
    public function getFormattedExpiryAttribute(): string
    {
        return $this->expires_at ? $this->expires_at->format('M d, Y') : 'No expiry';
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Active' => 'text-green-600 bg-green-50',
            'Used' => 'text-gray-600 bg-gray-50',
            'Expired' => 'text-red-600 bg-red-50',
            default => 'text-gray-600 bg-gray-50',
        };
    }
}
