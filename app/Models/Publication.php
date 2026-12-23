<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

abstract class Publication extends Content
{
    public function scopePublished(Builder $query, string $locale): Builder
    {
        abort_unless(array_key_exists($locale, config('app.site_locales')), 404);
        $query->where('status', 'published')->where('published_at', '<=', now());
        foreach (static::REQUIRED as $field) {
            $path = '$."'.$locale.'"';
            $query->whereRaw(
                "JSON_TYPE(JSON_EXTRACT($field, ?)) = 'STRING' AND JSON_UNQUOTE(JSON_EXTRACT($field, ?)) REGEXP '[^[:space:]]'",
                [$path, $path]
            );
        }

        return $query;
    }
}
