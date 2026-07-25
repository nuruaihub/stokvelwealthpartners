<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_member_id',
        'amount',
        'contribution_date',
        'status',
        'month_year',
        'notes',
    ];

    protected $casts = [
        'contribution_date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the member who made this contribution
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->contribution_date->format('M d, Y');
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'R' . number_format($this->amount, 2);
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Paid' => 'text-green-600 bg-green-50',
            'Pending' => 'text-yellow-600 bg-yellow-50',
            'Late' => 'text-red-600 bg-red-50',
            default => 'text-gray-600 bg-gray-50',
        };
    }
}
