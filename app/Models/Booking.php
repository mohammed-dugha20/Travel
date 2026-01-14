<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'trip_inventory_id',
        'booking_office_id',
        'booked_by_user_id',
        'status_id',
        'number_of_seats',
        'total_amount',
        'notes',
        'transaction_id',
        'payment_proof_path',
        'payment_verified_at',
        'payment_verified_by',
    ];

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        // When a booking is created, decrease available seats
        static::created(function (Booking $booking): void {
            if ($booking->tripInventory && $booking->number_of_seats) {
                $booking->tripInventory->decrement('available_seats', $booking->number_of_seats);
            }
        });

        // When a booking is updated, adjust available seats if necessary
        static::updated(function (Booking $booking): void {
            $tripInventoryChanged = $booking->isDirty('trip_inventory_id');
            $seatsChanged = $booking->isDirty('number_of_seats');

            if ($tripInventoryChanged || $seatsChanged) {
                $oldTripInventoryId = $booking->getOriginal('trip_inventory_id');
                $oldNumberOfSeats = $booking->getOriginal('number_of_seats') ?? 0;
                $newTripInventoryId = $booking->trip_inventory_id;
                $newNumberOfSeats = $booking->number_of_seats ?? 0;

                // If trip inventory changed, restore seats to old inventory
                if ($tripInventoryChanged && $oldTripInventoryId) {
                    $oldTripInventory = TripInventory::find($oldTripInventoryId);
                    if ($oldTripInventory) {
                        $oldTripInventory->increment('available_seats', $oldNumberOfSeats);
                    }
                }

                // Calculate seat difference if only seats changed
                if (!$tripInventoryChanged && $seatsChanged) {
                    $seatDifference = $newNumberOfSeats - $oldNumberOfSeats;
                    if ($booking->tripInventory && $seatDifference !== 0) {
                        if ($seatDifference > 0) {
                            $booking->tripInventory->decrement('available_seats', $seatDifference);
                        } else {
                            $booking->tripInventory->increment('available_seats', abs($seatDifference));
                        }
                    }
                } elseif ($tripInventoryChanged) {
                    // If trip inventory changed, decrease seats from new inventory
                    if ($booking->tripInventory && $newNumberOfSeats > 0) {
                        $booking->tripInventory->decrement('available_seats', $newNumberOfSeats);
                    }
                }
            }
        });

        // When a booking is deleted, increase available seats
        static::deleted(function (Booking $booking): void {
            if ($booking->tripInventory && $booking->number_of_seats) {
                $booking->tripInventory->increment('available_seats', $booking->number_of_seats);
            }
        });
    }

    /**
     * Get the trip inventory for the booking.
     */
    public function tripInventory(): BelongsTo
    {
        return $this->belongsTo(TripInventory::class);
    }

    /**
     * Get the office that made the booking.
     */
    public function bookingOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'booking_office_id');
    }

    /**
     * Get the user who made the booking.
     */
    public function bookedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by_user_id');
    }

    /**
     * Get the status of the booking.
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(BookingStatus::class, 'status_id');
    }

    /**
     * Get the user who verified the payment.
     */
    public function paymentVerifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_verified_by');
    }

    /**
     * Get the booking seats for the booking.
     */
    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    /**
     * Get the invoice for the booking.
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Get the payments for the booking.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the commission for the booking.
     */
    public function commission(): HasOne
    {
        return $this->hasOne(Commission::class);
    }

    /**
     * Get all customers for the booking through booking seats.
     */
    public function customers(): HasManyThrough
    {
        return $this->hasManyThrough(
            Customer::class,
            BookingSeat::class,
            'booking_id',
            'id',
            'id',
            'customer_id'
        );
    }

    /**
     * Get the primary customer (first customer in booking seats).
     */
    public function primaryCustomer(): ?Customer
    {
        return $this->bookingSeats()->with('customer')->first()?->customer;
    }

    /**
     * Get the review for this booking.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
