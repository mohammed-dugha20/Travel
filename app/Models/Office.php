<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Office extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'status',
        'logo_path',
        'cover_image_path',
        'description',
        'established_at',

    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'established_at' => 'date',
        ];
    }

    /**
     * Get the user that owns the office.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the contacts for the office.
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(OfficeContact::class);
    }

    /**
     * Get the trips for the office.
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Get the bookings made by this office.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'booking_office_id');
    }

    /**
     * Get the invoices for this office.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'billing_office_id');
    }

    /**
     * Get the commissions owed by this office.
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    /**
     * Get the reviews given by this office.
     */
    public function reviewsGiven(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    /**
     * Get the reviews received by this office.
     */
    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewed_id');
    }
}
