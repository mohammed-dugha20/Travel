<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Commission Rate
    |--------------------------------------------------------------------------
    |
    | The default commission rate for office bookings (as a decimal).
    | For example, 0.10 = 10%, 0.15 = 15%, etc.
    |
    */
    'commission_rate' => env('OFFICE_COMMISSION_RATE', 0.10),

    /*
    |--------------------------------------------------------------------------
    | Booking Office Commission Rate
    |--------------------------------------------------------------------------
    |
    | The commission rate for the office that creates the booking.
    | This is the percentage of the total booking amount that goes to the
    | booking office as profit.
    |
    */
    'booking_office_commission_rate' => env('BOOKING_OFFICE_COMMISSION_RATE', 0.10),

    /*
    |--------------------------------------------------------------------------
    | Platform Admin Commission Rate
    |--------------------------------------------------------------------------
    |
    | The commission rate for the platform administrator.
    | This is the percentage of the total booking amount that goes to the
    | platform admin as profit.
    |
    */
    'platform_admin_commission_rate' => env('PLATFORM_ADMIN_COMMISSION_RATE', 0.05),

    /*
    |--------------------------------------------------------------------------
    | Invoice Prefix
    |--------------------------------------------------------------------------
    |
    | The prefix to use for automatically generated invoice numbers.
    |
    */
    'invoice_prefix' => env('INVOICE_PREFIX', 'INV-'),

    /*
    |--------------------------------------------------------------------------
    | Default Payment Method
    |--------------------------------------------------------------------------
    |
    | The default payment method for onsite bookings.
    |
    */
    'default_payment_method' => env('DEFAULT_PAYMENT_METHOD', 'Onsite Cash'),
];






