<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityPostLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_post_id',
        'user_id',
    ];

    public $timestamps = true;

    // Relationships
    public function activityPost()
    {
        return $this->belongsTo(ActivityPost::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
