<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokvelsMember extends Model
{
    use HasFactory;

    protected $table = 'stokvel_members';

    protected $fillable = [
        'stokvel_id',
        'user_id',
        'role',
        'joined_at',
        'is_active',
        'member_id',
        'full_name',
        'id_number',
        'phone',
        'email',
        'address',
        'member_role',
        'monthly_contribution',
        'emergency_contact_name',
        'emergency_contact_phone',
        'profile_photo_url',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'is_active' => 'boolean',
        'monthly_contribution' => 'decimal:2',
    ];

    /**
     * Get the stokvel this membership belongs to
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Get the user this membership belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all contributions for this member
     */
    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class, 'stokvel_member_id');
    }

    /**
     * Get all loans for this member
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'stokvel_member_id');
    }

    /**
     * Get all meeting attendance records for this member
     */
    public function meetingAttendance(): HasMany
    {
        return $this->hasMany(MeetingAttendance::class, 'stokvel_member_id');
    }

    /**
     * Check if this member is a leader
     */
    public function isLeader(): bool
    {
        return $this->role === 'leader';
    }

    /**
     * Check if this member is active
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Generate a unique random member ID
     */
    public static function generateUniqueMemberId(): string
    {
        do {
            // Format: SM123456 (SM = Stokvel Member + 6 random digits)
            $memberId = 'SM' . str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (self::where('member_id', $memberId)->exists());

        return $memberId;
    }

    /**
     * Get total contributions
     */
    public function getTotalContributionsAttribute()
    {
        return $this->contributions()->where('status', 'Paid')->sum('amount');
    }

    /**
     * Get attendance rate
     */
    public function getAttendanceRateAttribute()
    {
        $total = $this->meetingAttendance()->count();
        if ($total === 0) return 0;

        $attended = $this->meetingAttendance()->where('attended', true)->count();
        return round(($attended / $total) * 100);
    }
}
