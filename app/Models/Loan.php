<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_member_id',
        'amount',
        'purpose',
        'loan_date',
        'status',
        'repayment_percentage',
        'monthly_payment',
        'duration_months',
        'expected_completion_date',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'expected_completion_date' => 'date',
        'amount' => 'decimal:2',
        'monthly_payment' => 'decimal:2',
        'repayment_percentage' => 'integer',
    ];

    /**
     * Get the member who took this loan
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }
}
