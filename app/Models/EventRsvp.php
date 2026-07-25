<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRsvp extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'stokvel_member_id',
        'status',
    ];

    /**
     * Get the event this RSVP belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the stokvel member who made this RSVP
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }
}
