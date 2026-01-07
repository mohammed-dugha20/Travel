<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPrice extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'trip_inventory_id',
        'type',
        'price',
    ];

    /**
     * Get the trip inventory that owns the price.
     */
    public function tripInventory(): BelongsTo
    {
        return $this->belongsTo(TripInventory::class);
    }
}
