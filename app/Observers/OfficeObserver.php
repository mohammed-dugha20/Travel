<?php

namespace App\Observers;

use App\Mail\OfficeApprovedMail;
use App\Models\Office;
use Illuminate\Support\Facades\Mail;

class OfficeObserver
{
    /**
     * Handle the Office "updated" event.
     * Send email when office status changes to 'approved'.
     */
    public function updated(Office $office): void
    {
        // Check if status was changed to 'approved'
        if ($office->isDirty('status') && $office->status === 'approved') {
            $oldStatus = $office->getOriginal('status');

            // Only send email if status changed from non-approved to approved
            if ($oldStatus !== 'approved' && $office->user && $office->user->email) {
                // Queue the email
                Mail::to($office->user->email)
                    ->queue(new OfficeApprovedMail($office));
            }
        }
    }
}
