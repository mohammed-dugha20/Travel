@extends('emails.layout')

@section('header', __('Payment Received'))

@section('content')
    <div class="alert alert-success">
        <strong>{{ __('Payment Received!') }}</strong> {{ __('We have received your payment successfully.') }}
    </div>

    <p>{{ __('Dear') }} {{ $booking->primaryCustomer()?->name ?? __('Customer') }},</p>

    <p>{{ __('Thank you for your payment. Your booking is being processed and you will receive a confirmation email once the payment is verified by our admin team.') }}
    </p>

    <div class="info-box">
        <h3>{{ __('Payment Receipt') }}</h3>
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
            <span class="info-label">{{ __('Payment Date') }}</span>
            <span class="info-value">{{ $booking->created_at->format('Y-m-d H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Status') }}</span>
            <span class="info-value">{{ __('Pending Verification') }}</span>
        </div>
    </div>

    <div class="info-box">
        <h3>{{ __('Booking Summary') }}</h3>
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
        <div class="info-row">
            <span class="info-label">{{ __('Service Office') }}</span>
            <span class="info-value">{{ $booking->tripInventory->trip->office->name }}</span>
        </div>
    </div>

    <div class="alert alert-info">
        <strong>{{ __('What Happens Next?') }}</strong>
        <ul style="margin: 10px 0 0 20px; padding: 0;">
            <li>{{ __('Our admin team will verify your payment') }}</li>
            <li>{{ __('You will receive a confirmation email once verified') }}</li>
            <li>{{ __('Your booking will be confirmed and finalized') }}</li>
            <li>{{ __('Trip details will be sent closer to the departure date') }}</li>
        </ul>
    </div>

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/bookings/{{ $booking->id }}" class="button">{{ __('View Booking Details') }}</a>
    </div>

    <div class="divider"></div>

    <p style="font-size: 14px; color: #999999;">
        {{ __('This is an automated receipt. Please keep it for your records. If you have any questions, contact our support team.') }}
    </p>
@endsection