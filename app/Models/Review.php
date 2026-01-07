<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'reviewer_id',
        'reviewed_id',
        'rating',
        'comment',
    ];

    /**
     * Get the booking that was reviewed.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the office that gave the review.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'reviewer_id');
    }

    /**
     * Get the office that received the review.
     */
    public function reviewed(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'reviewed_id');
    }
}
