<?php

namespace App\Services;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotifyContact
{
    public function send(ContactMessage $message): void
    {
        try {
            $recipient = config('mail.contact_recipient');
            if (! $recipient || (! app()->runningUnitTests() && (! app()->isProduction() || config('mail.default') !== 'smtp'))) {
                $message->update(['notification_status' => 'disabled']);

                return;
            }
            $claimed = ContactMessage::whereKey($message->id)->whereIn('notification_status', ['failed', 'disabled', 'pending'])->update(['notification_status' => 'sending']);
            if (! $claimed) {
                return;
            }
            try {
                Mail::to($recipient)->send(new ContactReceived($message));
            } catch (Throwable) {
                Log::warning('Contact notification failed');
                $message->update(['notification_status' => 'failed']);

                return;
            }
            $message->update(['notification_status' => 'sent', 'notified_at' => now()]);
        } catch (Throwable) {
            Log::warning('Unable to update contact notification state');
        }
    }
}
