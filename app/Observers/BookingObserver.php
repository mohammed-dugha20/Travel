<?php

namespace App\Observers;

use App\Mail\BookingStatusChangedMail;
use App\Mail\NewBookingReceivedMail;
use App\Mail\PaymentReceivedMail;
use App\Mail\PaymentVerifiedMail;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     * Automatically create three payment records for each booking:
     * 1. Booking office profit
     * 2. Platform admin profit
     * 3. Service office profit
     * 
     * Also send email notifications.
     */
    public function created(Booking $booking): void
    {
        // Get the trip's office (service office)
        $serviceOffice = $booking->tripInventory->trip->office;

        // Get commission rates from database settings (with fallback to config)
        $bookingOfficeRate = Setting::get('booking_office_commission_rate', config('office.booking_office_commission_rate', 0.10));
        $platformAdminRate = Setting::get('platform_admin_commission_rate', config('office.platform_admin_commission_rate', 0.05));

        $totalAmount = $booking->total_amount;

        // Calculate amounts for each payment type
        $bookingOfficeAmount = $totalAmount * $bookingOfficeRate;
        $platformAdminAmount = $totalAmount * $platformAdminRate;
        $serviceOfficeAmount = $totalAmount - $bookingOfficeAmount - $platformAdminAmount;

        // Calculate percentage for display
        $bookingOfficePercent = $bookingOfficeRate * 100;
        $platformAdminPercent = $platformAdminRate * 100;

        // 1. Create payment for booking office (office that created the booking)
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'booking_office_profit',
            'recipient_office_id' => auth()->user()->office()->first()->id,
            'amount' => $bookingOfficeAmount,
            'payment_method' => 'Commission',
            'is_paid' => false,
            'notes' => "Commission for booking office ({$bookingOfficePercent}% of total)",
        ]);

        // 2. Create payment for platform admin
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'platform_admin_profit',
            'recipient_office_id' => null, // Platform admin has no office
            'amount' => $platformAdminAmount,
            'payment_method' => 'Commission',
            'is_paid' => false,
            'notes' => "Platform admin commission ({$platformAdminPercent}% of total)",
        ]);

        // 3. Create payment for service office (office that owns the trip)
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'service_office_profit',
            'recipient_office_id' => $serviceOffice->id,
            'amount' => $serviceOfficeAmount,
            'payment_method' => 'Service Fee',
            'is_paid' => false,
            'notes' => "Service office revenue (remaining after commissions)",
        ]);

        // Send email notification to service office about new booking
        if ($serviceOffice && $serviceOffice->user && $serviceOffice->user->email) {
            Mail::to($serviceOffice->user->email)
                ->queue(new NewBookingReceivedMail($booking));
        }

        // Send payment received confirmation to customer
        $primaryCustomer = $booking->primaryCustomer();
        if ($primaryCustomer && $primaryCustomer->email) {
            Mail::to($primaryCustomer->email)
                ->queue(new PaymentReceivedMail($booking));
        }
    }

    /**
     * Handle the Booking "updated" event.
     * Send email notifications when payment is verified or status changes.
     */
    public function updated(Booking $booking): void
    {
        // Check if payment was just verified
        if ($booking->isDirty('payment_verified_at') && $booking->payment_verified_at) {
            // Send email to customer
            $primaryCustomer = $booking->primaryCustomer();
            if ($primaryCustomer && $primaryCustomer->email) {
                Mail::to($primaryCustomer->email)
                    ->queue(new PaymentVerifiedMail($booking, 'customer'));
            }

            // Send email to booking office
            if ($booking->bookingOffice && $booking->bookingOffice->user && $booking->bookingOffice->user->email) {
                Mail::to($booking->bookingOffice->user->email)
                    ->queue(new PaymentVerifiedMail($booking, 'office'));
            }
        }

        // Check if booking status changed
        if ($booking->isDirty('status_id') && $booking->status_id) {
            $oldStatusId = $booking->getOriginal('status_id');
            $oldStatus = null;

            if ($oldStatusId) {
                $oldBookingStatus = \App\Models\BookingStatus::find($oldStatusId);
                $oldStatus = $oldBookingStatus?->name;
            }

            // Send email to customer
            $primaryCustomer = $booking->primaryCustomer();
            if ($primaryCustomer && $primaryCustomer->email) {
                Mail::to($primaryCustomer->email)
                    ->queue(new BookingStatusChangedMail($booking, $oldStatus, 'customer'));
            }

            // Send email to booking office
            if ($booking->bookingOffice && $booking->bookingOffice->user && $booking->bookingOffice->user->email) {
                Mail::to($booking->bookingOffice->user->email)
                    ->queue(new BookingStatusChangedMail($booking, $oldStatus, 'office'));
            }
        }
    }
}
