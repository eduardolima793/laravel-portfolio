<?php

namespace App\Services;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotifyContact
{
    private const RETRYABLE_STATUSES = ['disabled', 'failed'];

    public function canRetry(ContactMessage $message): bool
    {
        return app()->isProduction()
            && config('mail.default') === 'smtp'
            && filled(config('mail.contact_recipient'))
            && in_array($message->notification_status, self::RETRYABLE_STATUSES, true);
    }

    public function send(ContactMessage $message): void
    {
        try {
            $recipient = config('mail.contact_recipient');
            if (! $recipient || (! app()->runningUnitTests() && (! app()->isProduction() || config('mail.default') !== 'smtp'))) {
                $this->attemptable($message)->update(['notification_status' => 'disabled']);

                return;
            }
            $claimed = $this->attemptable($message)->update(['notification_status' => 'sending']);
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

    /** @return Builder<ContactMessage> */
    private function attemptable(ContactMessage $message): Builder
    {
        return ContactMessage::whereKey($message->getKey())
            ->whereIn('notification_status', ['pending', ...self::RETRYABLE_STATUSES]);
    }
}
