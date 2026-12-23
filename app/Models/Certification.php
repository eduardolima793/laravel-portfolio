<?php

namespace App\Models;

class Certification extends Content
{
    protected $fillable = ['title', 'issuer', 'achieved_date', 'status', 'credential_url', 'sort_order', 'visible'];

    protected function casts(): array
    {
        return ['achieved_date' => 'date', 'visible' => 'boolean'];
    }
}
