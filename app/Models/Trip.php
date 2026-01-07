<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'office_id',
        'title',
        'description',
        'status',
        'destination',
        'duration',
    ];

    /**
     * Get the office that owns the trip.
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Get the inventories for the trip.
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(TripInventory::class);
    }

    /**
     * Get the photos for the trip.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(TripPhoto::class);
    }
}
