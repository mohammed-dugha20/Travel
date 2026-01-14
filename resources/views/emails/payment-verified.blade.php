@extends('emails.layout')

@section('header', __('Payment Verified'))

@section('content')
    <div class="alert alert-success">
        <strong>{{ __('Payment Confirmed!') }}</strong> {{ __('Your payment has been verified by our admin team.') }}
    </div>

    @if($recipientType === 'customer')
        <p>{{ __('Dear') }} {{ $booking->primaryCustomer()?->name ?? __('Customer') }},</p>

        <p>{{ __('We are pleased to confirm that your payment for booking #:id has been verified and processed successfully.', ['id' => $booking->id]) }}
        </p>
    @else
        <p>{{ __('Dear') }} {{ $booking->bookingOffice?->name ?? __('Office') }},</p>

        <p>{{ __('The payment for booking #:id has been verified by the admin. The booking is now confirmed.', ['id' => $booking->id]) }}
        </p>
    @endif

    <div class="info-box">
        <h3>{{ __('Payment Details') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Booking ID') }}</span>
            <span class="info-value">#{{ $booking->id }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Amount Paid') }}</span>
            <span class="info-value">${{ number_format($booking->total_amount, 2) }}</span>
        </div>
        @if($booking->transaction_id)
            <div class="info-row">
                <span class="info-label">{{ __('Transaction ID') }}</span>
                <span class="info-value">{{ $booking->transaction_id }}</span>
            </div>
        @endif
        <div class="info-row">
            <span class="info-label">{{ __('Verified Date') }}</span>
            <span class="info-value">
                @if($booking->payment_verified_at)
                    {{ \Carbon\Carbon::parse($booking->payment_verified_at)->format('Y-m-d H:i') }}
                @else
                    {{ now()->format('Y-m-d H:i') }}
                @endif
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Status') }}</span>
            <span class="info-value">{{ $booking->status?->name ?? __('Confirmed') }}</span>
        </div>
    </div>

    <div class="info-box">
        <h3>{{ __('Trip Information') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Trip Title') }}</span>
            <span class="info-value">{{ $booking->tripInventory->trip->title }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Number of Seats') }}</span>
            <span class="info-value">{{ $booking->number_of_seats }}</span>
        </div>
        @if($booking->tripInventory->start_datetime)
            <div class="info-row">
                <span class="info-label">{{ __('Start Date') }}</span>
                <span class="info-value">{{ $booking->tripInventory->start_datetime->format('Y-m-d H:i') }}</span>
            </div>
        @endif
        @if($booking->tripInventory->end_datetime)
            <div class="info-row">
                <span class="info-label">{{ __('End Date') }}</span>
                <span class="info-value">{{ $booking->tripInventory->end_datetime->format('Y-m-d H:i') }}</span>
            </div>
        @endif
    </div>

    @if($recipientType === 'customer')
        <h3>{{ __('What\'s Next?') }}</h3>
        <ul style="color: #666666; margin-left: 20px; margin-bottom: 20px;">
            <li>{{ __('Your booking is now confirmed') }}</li>
            <li>{{ __('You will receive trip details closer to the departure date') }}</li>
            <li>{{ __('Please arrive at the meeting point on time') }}</li>
            <li>{{ __('Contact the office if you have any questions') }}</li>
        </ul>
    @endif

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/{{ $recipientType === 'customer' ? 'bookings' : 'office/bookings' }}/{{ $booking->id }}"
            class="button">{{ __('View Booking Details') }}</a>
    </div>

    <div class="divider"></div>

    <p style="font-size: 14px; color: #999999;">
        {{ __('Thank you for choosing our service. We look forward to serving you!') }}
    </p>
@endsection