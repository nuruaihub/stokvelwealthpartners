<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityPostImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_post_id',
        'image_path',
        'order',
    ];

    protected $appends = ['image_url'];

    // Relationships
    public function activityPost()
    {
        return $this->belongsTo(ActivityPost::class);
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return $this->image_path ? asset($this->image_path) : null;
    }
}
