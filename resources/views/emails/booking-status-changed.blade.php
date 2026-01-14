@extends('emails.layout')

@section('header', __('Booking Status Updated'))

@section('content')
    @php
        $statusName = $booking->status?->name ?? __('Updated');
        $statusClass = match ($statusName) {
            'confirmed', 'Confirmed' => 'alert-success',
            'cancelled', 'Cancelled' => 'alert-warning',
            'completed', 'Completed' => 'alert-info',
            default => 'alert-info'
        };
    @endphp

    <div class="alert {{ $statusClass }}">
        <strong>{{ __('Status Update!') }}</strong>
        {{ __('Your booking status has been updated to: :status', ['status' => $statusName]) }}
    </div>

    @if($recipientType === 'customer')
        <p>{{ __('Dear') }} {{ $booking->primaryCustomer()?->name ?? __('Customer') }},</p>
    @else
        <p>{{ __('Dear') }} {{ $booking->bookingOffice?->name ?? __('Office') }},</p>
    @endif

    <p>{{ __('The status of your booking has been updated. Please review the details below.') }}</p>

    <div class="info-box">
        <h3>{{ __('Booking Information') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Booking ID') }}</span>
            <span class="info-value">#{{ $booking->id }}</span>
        </div>
        @if($oldStatus)
            <div class="info-row">
                <span class="info-label">{{ __('Previous Status') }}</span>
                <span class="info-value">{{ $oldStatus }}</span>
            </div>
        @endif
        <div class="info-row">
            <span class="info-label">{{ __('New Status') }}</span>
            <span class="info-value"><strong>{{ $statusName }}</strong></span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Updated At') }}</span>
            <span class="info-value">{{ now()->format('Y-m-d H:i') }}</span>
        </div>
    </div>

    <div class="info-box">
        <h3>{{ __('Trip Details') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Trip Title') }}</span>
            <span class="info-value">{{ $booking->tripInventory->trip->title }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Number of Seats') }}</span>
            <span class="info-value">{{ $booking->number_of_seats }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Total Amount') }}</span>
            <span class="info-value">${{ number_format($booking->total_amount, 2) }}</span>
        </div>
        @if($booking->tripInventory->start_datetime)
        <div class="info-row">
            <span class="info-label">{{ __('Start Date') }}</span>
            <span class="info-value">{{ $booking->tripInventory->start_datetime->format('Y-m-d H:i') }}</span>
        </div>
        @endif
    </div>

    @if($statusName === 'confirmed' || $statusName === 'Confirmed')
        <div class="alert alert-success">
            <strong>{{ __('Great News!') }}</strong> {{ __('Your booking is confirmed. Please prepare for your trip.') }}
        </div>
    @elseif($statusName === 'cancelled' || $statusName === 'Cancelled')
        <div class="alert alert-warning">
            <strong>{{ __('Booking Cancelled') }}</strong>
            {{ __('This booking has been cancelled. If you have any questions, please contact support.') }}
        </div>
    @elseif($statusName === 'completed' || $statusName === 'Completed')
        <div class="alert alert-info">
            <strong>{{ __('Trip Completed!') }}</strong>
            {{ __('We hope you enjoyed your trip. Please consider leaving a review.') }}
        </div>
    @endif

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/{{ $recipientType === 'customer' ? 'bookings' : 'office/bookings' }}/{{ $booking->id }}"
            class="button">{{ __('View Booking Details') }}</a>
    </div>

    <div class="divider"></div>

    <p style="font-size: 14px; color: #999999;">
        {{ __('If you have any questions about this status change, please contact our support team.') }}
    </p>
@endsection