<?php

namespace App\Models;

class Experience extends Content
{
    protected $fillable = ['company', 'role', 'description', 'highlights', 'start_date', 'end_date', 'sort_order', 'visible'];

    protected function casts(): array
    {
        return ['role' => 'array', 'description' => 'array', 'highlights' => 'array', 'visible' => 'boolean'];
    }
}
