<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'stokvel_id',
        'type',
        'title',
        'message',
        'action_url',
        'related_id',
        'related_type',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the notification
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the stokvel associated with the notification
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Scope to get unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope to get read notifications
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Scope to filter by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get recent notifications
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Mark notification as unread
     */
    public function markAsUnread()
    {
        $this->update(['is_read' => false]);
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get icon based on type
     */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'event' => 'pi pi-calendar',
            'loan' => 'pi pi-money-bill',
            'contribution' => 'pi pi-wallet',
            'announcement' => 'pi pi-megaphone',
            'resource' => 'pi pi-file',
            'rsvp' => 'pi pi-check-circle',
            default => 'pi pi-bell',
        };
    }

    /**
     * Get color based on type
     */
    public function getColorAttribute(): string
    {
        return match ($this->type) {
            'event' => 'text-blue-600 bg-blue-50',
            'loan' => 'text-green-600 bg-green-50',
            'contribution' => 'text-purple-600 bg-purple-50',
            'announcement' => 'text-orange-600 bg-orange-50',
            'resource' => 'text-indigo-600 bg-indigo-50',
            'rsvp' => 'text-emerald-600 bg-emerald-50',
            default => 'text-gray-600 bg-gray-50',
        };
    }
}
