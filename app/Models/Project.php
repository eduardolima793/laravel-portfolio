<?php

namespace App\Models;

class Project extends Publication
{
    protected $fillable = ['slug', 'title', 'summary', 'body', 'technologies', 'cover_path', 'attachment_path', 'external_url', 'repository_url', 'featured', 'status', 'published_at', 'sort_order'];

    protected function casts(): array
    {
        return ['title' => 'array', 'summary' => 'array', 'body' => 'array', 'technologies' => 'array', 'featured' => 'boolean', 'published_at' => 'datetime'];
    }

    protected const REQUIRED = ['title', 'summary', 'body'];
}
