<?php

namespace App\Models;

class Education extends Content
{
    protected $table = 'educations';

    protected $fillable = ['institution', 'degree', 'description', 'start_date', 'end_date', 'sort_order', 'visible'];

    protected function casts(): array
    {
        return ['degree' => 'array', 'description' => 'array', 'visible' => 'boolean'];
    }
}
