@extends('emails.layout')

@section('header', __('Office Registration Approved'))

@section('content')
    <div class="alert alert-success">
        <strong>{{ __('Congratulations!') }}</strong>
        {{ __('Your office registration has been approved by our admin team.') }}
    </div>

    <p>{{ __('Dear') }} {{ $office->user->name }},</p>

    <p>{{ __('We are pleased to inform you that your office registration has been approved. You can now access all features of the platform and start managing your trips.') }}
    </p>

    <div class="info-box">
        <h3>{{ __('Office Details') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('Office Name') }}</span>
            <span class="info-value">{{ $office->name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Address') }}</span>
            <span class="info-value">{{ $office->address }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('Status') }}</span>
            <span class="info-value">{{ ucfirst($office->status) }}</span>
        </div>
        @if($office->established_at)
            <div class="info-row">
                <span class="info-label">{{ __('Established Date') }}</span>
                <span class="info-value">{{ $office->established_at->format('Y-m-d') }}</span>
            </div>
        @endif
    </div>

    <h3>{{ __('Next Steps') }}</h3>
    <ul style="color: #666666; margin-left: 20px; margin-bottom: 20px;">
        <li>{{ __('Log in to your office panel') }}</li>
        <li>{{ __('Complete your office profile') }}</li>
        <li>{{ __('Add your trips and manage bookings') }}</li>
        <li>{{ __('Start accepting bookings from customers') }}</li>
    </ul>

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/office" class="button">{{ __('Access Office Panel') }}</a>
    </div>

    <div class="divider"></div>

    <p style="font-size: 14px; color: #999999;">
        {{ __('If you have any questions or need assistance, please contact our support team.') }}
    </p>
@endsection