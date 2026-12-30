<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'block_name',
        'type',
        'capacity',
        'current_occupancy',
        'status',
        'price_per_month',
    ];

    protected $casts = [
        'price_per_month' => 'decimal:2',
        'capacity' => 'integer',
        'current_occupancy' => 'integer',
    ];

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function activeAllocations(): HasMany
    {
        return $this->hasMany(Allocation::class)->where('status', 'active');
    }

    public function isAvailable(): bool
    {
        return $this->current_occupancy < $this->capacity;
    }

    public function isFull(): bool
    {
        return $this->current_occupancy >= $this->capacity;
    }

    public function availableSlots(): int
    {
        return max(0, $this->capacity - $this->current_occupancy);
    }
}
