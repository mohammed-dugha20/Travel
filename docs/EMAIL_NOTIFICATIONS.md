# Email Notification System - Setup Guide

## Overview

The email notification system has been successfully implemented using Resend and Laravel's queue system. Emails are sent automatically for key events in the Travel Agency platform.

## Implemented Notifications

### 1. Office Approval Email
**Trigger**: When admin changes office status to 'approved'
**Recipient**: Office owner
**Content**: Approval confirmation, office details, next steps

### 2. New Booking Received Email
**Trigger**: When a new booking is created
**Recipient**: Service office (trip owner)
**Content**: Booking details, trip information, customer details

### 3. Payment Received Email
**Trigger**: When a booking is created
**Recipient**: Customer (primary customer)
**Content**: Payment receipt, booking summary, verification timeline

### 4. Payment Verified Email
**Trigger**: When admin verifies payment (`payment_verified_at` is set)
**Recipients**: Customer AND booking office
**Content**: Payment confirmation, booking details, next steps

### 5. Booking Status Changed Email
**Trigger**: When booking status changes
**Recipients**: Customer AND booking office
**Content**: Status update, booking information, relevant actions

## Configuration Required

### 1. Environment Variables

Ensure your `.env` file has the following configured:

```env
MAIL_MAILER=resend
RESEND_API_KEY=your_resend_api_key_here
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

# Queue Configuration
QUEUE_CONNECTION=database
```

### 2. Database Queue Setup

Run the following commands to set up the queue system:

```bash
# Create the jobs table (if not already created)
php artisan queue:table

# Run the migration
php artisan migrate

# Create failed jobs table (for monitoring)
php artisan queue:failed-table
php artisan migrate
```

### 3. Start the Queue Worker

For emails to be sent, you MUST run a queue worker:

```bash
# Development
php artisan queue:work

# Production (with Supervisor recommended)
php artisan queue:work --tries=3 --timeout=90
```

## Testing the System

### Test Office Approval Email

1. Login as Platform Admin
2. Navigate to **Offices** → Select a pending office
3. Change status to `approved` and save
4. Check the office owner's email inbox

### Test New Booking Email

1. Create a new booking (via Office Panel or public booking form)
2. Check the service office owner's email inbox
3. Check the customer's email inbox for payment received confirmation

### Test Payment Verification Email

1. Login as Platform Admin
2. Navigate to **Bookings** → Edit a booking
3. Set `Payment Verified At` to current date/time
4. Save the booking
5. Check both customer and booking office emails

### Test Booking Status Change Email

1. Login as Platform Admin
2. Navigate to **Bookings** → Edit a booking
3. Change the status (e.g., from Pending to Confirmed)
4. Save the booking
5. Check both customer and booking office emails

## Monitoring

### Check Queue Status

```bash
# View queued jobs
php artisan queue:monitor

# View failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Clear failed jobs
php artisan queue:flush
```

### Email Logs

When using `log` driver for testing, emails are logged to:
- `storage/logs/laravel.log`

## Multi-Language Support

Emails automatically use the application's locale. Translation keys have been added to:
- `lang/en.json` (English)
- `lang/ar.json` (Arabic - RTL supported)
- `lang/km.json` (Khmer)

To change the email language, set the application locale before sending:
```php
app()->setLocale('ar'); // Arabic
app()->setLocale('km'); // Khmer
```

## Production Deployment

### Supervisor Configuration

Create `/etc/supervisor/conf.d/travel-agency-worker.conf`:

```ini
[program:travel-agency-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
stopwaitsecs=3600
```

Then run:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start travel-agency-worker:*
```

## Troubleshooting

### Emails Not Sending

1. **Check queue worker is running**: `ps aux | grep queue:work`
2. **Check failed jobs**: `php artisan queue:failed`
3. **Verify Resend API key**: Check `.env` file
4. **Check logs**: `tail -f storage/logs/laravel.log`

### Email Content Issues

1. **Check email templates**: `resources/views/emails/`
2. **Verify translation keys**: `lang/en.json`
3. **Test with log driver**: Set `MAIL_MAILER=log` temporarily

### Observer Not Triggering

1. **Verify observer is registered**: Check `app/Providers/AppServiceProvider.php`
2. **Clear config cache**: `php artisan config:clear`
3. **Check model events**: Ensure you're using Eloquent methods (not raw queries)

## File Structure

```
app/
├── Mail/
│   ├── OfficeApprovedMail.php
│   ├── NewBookingReceivedMail.php
│   ├── PaymentVerifiedMail.php
│   ├── BookingStatusChangedMail.php
│   └── PaymentReceivedMail.php
├── Observers/
│   ├── OfficeObserver.php
│   └── BookingObserver.php (enhanced)
└── Providers/
    └── AppServiceProvider.php (observers registered)

resources/views/emails/
├── layout.blade.php
├── office-approved.blade.php
├── new-booking-received.blade.php
├── payment-verified.blade.php
├── booking-status-changed.blade.php
└── payment-received.blade.php

lang/
├── en.json (email translations added)
├── ar.json (email translations added)
└── km.json (email translations added)
```

## Support

For issues or questions:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check queue failed jobs: `php artisan queue:failed`
3. Review Resend dashboard for delivery status
4. Contact system administrator

---

**Implementation Date**: {{ now()->format('Y-m-d') }}
**Laravel Version**: 11.x
**Email Service**: Resend
**Queue Driver**: Database
