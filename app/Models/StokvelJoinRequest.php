<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokvelJoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_id',
        'user_id',
        'status',
        'phone',
        'id_number',
        'address',
        'message',
        'submitted_documents',
        'motivation',
    ];

    protected $casts = [
        'submitted_documents' => 'array',
    ];

    /**
     * Get the votes on this request
     */
    public function votes(): HasMany
    {
        return $this->hasMany(JoinRequestVote::class, 'stokvel_join_request_id');
    }

    /**
     * Get the comments on this request
     */
    public function comments(): HasMany
    {
        return $this->hasMany(JoinRequestComment::class, 'stokvel_join_request_id');
    }

    /**
     * Get the stokvel the request is for
     */
    public function stokvel(): BelongsTo
    {
        return $this->belongsTo(Stokvel::class);
    }

    /**
     * Get the user who made the request
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
