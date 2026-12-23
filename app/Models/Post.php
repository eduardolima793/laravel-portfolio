<?php

namespace App\Models;

class Post extends Publication
{
    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'cover_path', 'attachment_path', 'status', 'published_at', 'author_id', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['title' => 'array', 'excerpt' => 'array', 'body' => 'array', 'published_at' => 'datetime', 'seo_title' => 'array', 'seo_description' => 'array'];
    }

    protected const REQUIRED = ['title', 'excerpt', 'body'];
}
