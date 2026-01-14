@extends('emails.layout')

@section('header', __('New Booking Received'))

@section('content')
    <div class="alert alert-info">
        <strong>{{ __('New Booking Alert!') }}</strong> {{ __('You have received a new booking for one of your trips.') }}
    </div>

    <p>{{ __('Dear') }} {{ $booking->tripInventory->trip->office->name }},</p>

    <p>{{ __('A new booking has been made for your trip. Please review the details below and prepare accordingly.') }}</p>

    <div class="info-box">
        <h3>{{ __('Booking Details') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Booking ID') }}</span>
            <span class="info-value">#{{ $booking->id }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Number of Seats') }}</span>
            <span class="info-value">{{ $booking->number_of_seats }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Total Amount') }}</span>
            <span class="info-value">${{ number_format($booking->total_amount, 2) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Booking Date') }}</span>
            <span class="info-value">{{ $booking->created_at->format('Y-m-d H:i') }}</span>
        </div>
        @if($booking->bookingOffice)
            <div class="info-row">
                <span class="info-label">{{ __('Booked By') }}</span>
                <span class="info-value">{{ $booking->bookingOffice->name }}</span>
            </div>
        @endif
    </div>

    <div class="info-box">
        <h3>{{ __('Trip Information') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Trip Title') }}</span>
            <span class="info-value">{{ $booking->tripInventory->trip->title }}</span>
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
            <span class="info-label">{{ __('Available Seats') }}</span>
            <span class="info-value">{{ $booking->tripInventory->available_seats }} /
                {{ $booking->tripInventory->total_seats }}</span>
        </div>
    </div>

    @if($booking->primaryCustomer())
        <div class="info-box">
            <h3>{{ __('Primary Customer') }}</h3>
            <div class="info-row">
                <span class="info-label">{{ __('Name') }}</span>
                <span class="info-value">{{ $booking->primaryCustomer()->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ __('Email') }}</span>
                <span class="info-value">{{ $booking->primaryCustomer()->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ __('Phone') }}</span>
                <span class="info-value">{{ $booking->primaryCustomer()->phone }}</span>
            </div>
        </div>
    @endif

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/office/bookings/{{ $booking->id }}"
            class="button">{{ __('View Booking Details') }}</a>
    </div>

    <div class="divider"></div>

    <p style="font-size: 14px; color: #999999;">
        {{ __('Please ensure all preparations are made for this booking. Contact the customer if you need additional information.') }}
    </p>
@endsection