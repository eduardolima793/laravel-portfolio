<?php

namespace App\Models;

class ContactMessage extends Content
{
    protected $fillable = ['name', 'email', 'subject', 'message', 'privacy_ack_at', 'read_at', 'notification_status', 'notified_at'];

    protected function casts(): array
    {
        return ['privacy_ack_at' => 'datetime', 'read_at' => 'datetime', 'notified_at' => 'datetime'];
    }
}
