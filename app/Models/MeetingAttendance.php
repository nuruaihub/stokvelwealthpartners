<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingAttendance extends Model
{
    use HasFactory;

    protected $table = 'meeting_attendance';

    protected $fillable = [
        'stokvel_member_id',
        'meeting_name',
        'meeting_date',
        'attended',
        'notes',
    ];

    protected $casts = [
        'meeting_date' => 'date',
        'attended' => 'boolean',
    ];

    /**
     * Get the member this attendance record belongs to
     */
    public function stokvelMember(): BelongsTo
    {
        return $this->belongsTo(StokvelsMember::class);
    }
}
