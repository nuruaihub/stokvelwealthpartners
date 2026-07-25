<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'stokvel_id',
        'user_id',
        'title',
        'description',
        'category',
        'amount',
        'purchase_date',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'amount' => 'decimal:2',
    ];

    protected $appends = ['formatted_amount', 'likes_count', 'comments_count', 'is_liked_by_user'];

    // Relationships
    public function stokvel()
    {
        return $this->belongsTo(Stokvel::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(ActivityPostImage::class)->orderBy('order');
    }

    public function likes()
    {
        return $this->hasMany(ActivityPostLike::class);
    }

    public function comments()
    {
        return $this->hasMany(ActivityPostComment::class)->latest();
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        return $this->amount ? 'R' . number_format($this->amount, 2) : null;
    }

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }

    public function getIsLikedByUserAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        return $this->likes()->where('user_id', auth()->id())->exists();
    }

    // Helper methods
    public function toggleLike($userId)
    {
        $like = $this->likes()->where('user_id', $userId)->first();

        if ($like) {
            $like->delete();
            return false; // unliked
        } else {
            $this->likes()->create(['user_id' => $userId]);
            return true; // liked
        }
    }

    public function addComment($userId, $comment)
    {
        return $this->comments()->create([
            'user_id' => $userId,
            'comment' => $comment,
        ]);
    }
}
