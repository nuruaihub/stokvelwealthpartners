<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokvelCycle extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_id',
        'name',
        'start_date',
        'end_date',
        'status',
        'contribution_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'contribution_amount' => 'decimal:2',
    ];

    /**
     * Get the stokvel this cycle belongs to.
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Get members included in this cycle.
     */
    public function cycleMembers(): BelongsToMany
    {
        return $this->belongsToMany(StokvelsMember::class, 'stokvel_cycle_members', 'stokvel_cycle_id', 'stokvel_member_id')
            ->withPivot('status', 'joined_cycle_at')
            ->withTimestamps();
    }

    /**
     * Get contributions for this cycle.
     */
    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class, 'stokvel_cycle_id');
    }

    /**
     * Get loans for this cycle.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'stokvel_cycle_id');
    }
}
