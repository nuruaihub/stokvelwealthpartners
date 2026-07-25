<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityPostComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_post_id',
        'user_id',
        'comment',
    ];

    protected $appends = ['time_ago'];

    // Relationships
    public function activityPost()
    {
        return $this->belongsTo(ActivityPost::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
