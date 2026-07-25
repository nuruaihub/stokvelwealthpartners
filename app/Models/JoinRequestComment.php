<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JoinRequestComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_join_request_id',
        'user_id',
        'comment',
    ];

    public function joinRequest(): BelongsTo
    {
        return $this->belongsTo(StokvelJoinRequest::class, 'stokvel_join_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
