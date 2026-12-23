<?php

namespace App\Models;

class Skill extends Content
{
    protected $fillable = ['name', 'category', 'sort_order', 'visible'];

    protected function casts(): array
    {
        return ['category' => 'array', 'visible' => 'boolean'];
    }
}
