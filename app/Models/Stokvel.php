<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Stokvel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'random_id',
        'description',
        'type',
        'invitation_code',
        'location',
        'contribution_amount',
        'contribution_frequency',
        'meeting_day',
        'meeting_time',
        'expected_members',
        'creator_id',
        'is_active',
        'is_public',
        'public_status',
        'public_rejection_reason',
        'category',
        'prerequisites',
        'prerequisite_custom_fields',
        'public_rules',
        'logo_path',
        'cover_image_path',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($stokvel) {
            if (empty($stokvel->random_id)) {
                $stokvel->random_id = 'stk_' . Str::lower(Str::random(12));
            }
            if (empty($stokvel->slug)) {
                $stokvel->slug = Str::slug($stokvel->name) . '-' . Str::random(5);
            }
        });
    }

    protected $casts = [
        'contribution_amount' => 'decimal:2',
        'expected_members' => 'integer',
        'is_active' => 'boolean',
        'is_public' => 'boolean',
        'prerequisites' => 'array',
        'prerequisite_custom_fields' => 'array',
    ];

    /**
     * Get the creator of the stokvel
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Get all members of the stokvel
     */
    public function members(): HasMany
    {
        return $this->hasMany(StokvelsMember::class);
    }

    /**
     * Get active members only
     */
    public function activeMembers()
    {
        return $this->members()->where('is_active', true);
    }

    /**
     * Get active members count
     */
    public function getActiveMembersCountAttribute()
    {
        return $this->activeMembers()->count();
    }

    /**
     * Generate a unique invitation code
     */
    /**
     * Generate a unique invitation code
     */
    public static function generateInvitationCode(): string
    {
        do {
            // Format: STOK-XXX-000-000
            $letters = strtoupper(Str::random(3));
            $numbers1 = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $numbers2 = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);

            $code = "STOK-{$letters}-{$numbers1}-{$numbers2}";
        } while (self::where('invitation_code', $code)->exists());

        return $code;
    }

    /**
     * Get join requests for the stokvel
     */
    public function requests(): HasMany
    {
        return $this->hasMany(StokvelJoinRequest::class);
    }

    /**
     * Add a member to the stokvel
     */
    public function addMember(User $user, string $role = 'member'): StokvelsMember
    {
        return $this->members()->create([
            'user_id' => $user->id,
            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => $user->name,
            'email' => $user->email,
            'role' => $role,
            'member_role' => $role === 'leader' ? 'Chairperson' : 'Member',
            'joined_at' => now(),
            'is_active' => true,
            'monthly_contribution' => 0,
        ]);
    }

    /**
     * Get all resources belonging to this stokvel
     */
    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    /**
     * Get all events belonging to this stokvel
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get all announcements belonging to this stokvel
     */
    /**
     * Get all cycles belonging to this stokvel
     */
    public function cycles(): HasMany
    {
        return $this->hasMany(StokvelCycle::class);
    }

    /**
     * Get current active cycle
     */
    public function activeCycle()
    {
        return $this->hasOne(StokvelCycle::class)->where('status', 'active')->latestOfMany();
    }
}

