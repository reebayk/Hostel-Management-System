<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'room_id',
        'join_date',
        'leave_date',
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
        'leave_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function complete(): void
    {
        $this->update([
            'status' => 'completed',
            'leave_date' => now()->toDateString(),
        ]);
    }
}
