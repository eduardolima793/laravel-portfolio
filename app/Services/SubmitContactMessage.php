<?php

namespace App\Services;

use App\Models\ContactMessage;

class SubmitContactMessage
{
    public function __construct(private readonly NotifyContact $notify) {}

    /**
     * @param  array{name: string, email: string, subject?: string|null, message: string}  $data
     */
    public function handle(array $data): void
    {
        $message = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'privacy_ack_at' => now(),
        ]);
        $this->notify->send($message);

    }
}
