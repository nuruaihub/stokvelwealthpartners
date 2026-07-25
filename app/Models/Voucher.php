<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_id',
        'created_by',
        'title',
        'description',
        'points_required',
        'value',
        'image_url',
        'category',
        'stock_quantity',
        'is_active',
        'expiry_date',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'is_active' => 'boolean',
        'expiry_date' => 'date',
    ];

    /**
     * Get the stokvel that owns the voucher
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Get the user who created the voucher
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all redemptions for this voucher
     */
    public function redemptions(): HasMany
    {
        return $this->hasMany(VoucherRedemption::class);
    }

    /**
     * Check if voucher is available for redemption
     */
    public function isAvailable(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expiry_date && $this->expiry_date->isPast()) {
            return false;
        }

        if ($this->stock_quantity !== null && $this->stock_quantity <= 0) {
            return false;
        }

        return true;
    }

    /**
     * Check if member can redeem this voucher
     */
    public function canBeRedeemedBy($member): bool
    {
        if (!$this->isAvailable()) {
            return false;
        }

        $memberPoints = MemberPoints::where('stokvel_member_id', $member->id)->first();

        if (!$memberPoints || $memberPoints->points < $this->points_required) {
            return false;
        }

        return true;
    }

    /**
     * Get formatted value
     */
    public function getFormattedValueAttribute(): string
    {
        return 'R' . number_format($this->value, 2);
    }

    /**
     * Get category color for UI
     */
    public function getCategoryColorAttribute(): string
    {
        return match ($this->category) {
            'Grocery' => 'bg-green-500',
            'Electricity' => 'bg-yellow-500',
            'Airtime' => 'bg-blue-500',
            'Fuel' => 'bg-red-500',
            'Shopping' => 'bg-purple-500',
            default => 'bg-gray-500',
        };
    }
}
