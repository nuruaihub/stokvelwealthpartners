<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_id',
        'created_by',
        'title',
        'description',
        'event_date',
        'event_time',
        'location',
        'type',
        'max_attendees',
    ];

    protected $casts = [
        'event_date' => 'date',
        'max_attendees' => 'integer',
    ];

    /**
     * Get the stokvel this event belongs to
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Get the user who created this event
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all RSVPs for this event
     */
    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    /**
     * Get current user's RSVP status
     */
    public function getUserRsvpStatus(?int $userId = null): ?string
    {
        $userId = $userId ?? auth()->id();

        $rsvp = $this->rsvps()
            ->whereHas('stokvelMember', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->first();

        return $rsvp?->status;
    }

    /**
     * Get count of "Going" RSVPs
     */
    public function getGoingCountAttribute(): int
    {
        return $this->rsvps()->where('status', 'Going')->count();
    }

    /**
     * Get count of "Maybe" RSVPs
     */
    public function getMaybeCountAttribute(): int
    {
        return $this->rsvps()->where('status', 'Maybe')->count();
    }

    /**
     * Get count of "Not Going" RSVPs
     */
    public function getNotGoingCountAttribute(): int
    {
        return $this->rsvps()->where('status', 'Not Going')->count();
    }

    /**
     * Check if event is at capacity
     */
    public function isAtCapacity(): bool
    {
        if ($this->max_attendees === null) {
            return false;
        }

        return $this->going_count >= $this->max_attendees;
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->event_date->format('M d, Y');
    }

    /**
     * Get formatted time
     */
    public function getFormattedTimeAttribute(): string
    {
        return \Carbon\Carbon::parse($this->event_time)->format('g:i A');
    }

    /**
     * Check if event is upcoming
     */
    public function isUpcoming(): bool
    {
        return $this->event_date->isFuture() || $this->event_date->isToday();
    }

    /**
     * Check if event is past
     */
    public function isPast(): bool
    {
        return $this->event_date->isPast() && !$this->event_date->isToday();
    }
}
