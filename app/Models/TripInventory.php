<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripInventory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'trip_id',
        'start_date',
        'end_date',
        'total_seats',
        'available_seats',
        'status',
        
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    /**
     * Get the trip that owns the inventory.
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Get the prices for the trip inventory.
     */
    public function prices(): HasMany
    {
        return $this->hasMany(TripPrice::class);
    }

    /**
     * Get the bookings for the trip inventory.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
