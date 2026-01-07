<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'payment_type',
        'recipient_office_id',
        'amount',
        'payment_method',
        'transaction_id',
        'is_paid',
        'paid_at',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_paid' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the booking that owns the payment.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the office that receives this payment.
     */
    public function recipientOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'recipient_office_id');
    }

    /**
     * Get the payment type label.
     */
    public function getPaymentTypeLabel(): string
    {
        return match($this->payment_type) {
            'booking_office_profit' => 'Booking Office Profit',
            'platform_admin_profit' => 'Platform Admin Profit',
            'service_office_profit' => 'Service Office Profit',
            default => 'Unknown',
        };
    }
}
