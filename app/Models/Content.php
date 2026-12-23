<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class Content extends Model
{
    use HasFactory;

    public function text(string $field, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $text = $this->{$field}[$locale] ?? null;
        if (is_string($text) && trim($text) !== '') {
            return $text;
        }

        if (! $this instanceof Publication && in_array($locale, ['de', 'fr'], true)) {
            return $this->{$field}['en'] ?? '';
        }

        return '';
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visible', true)->orderBy('sort_order')->orderBy('id');
    }
}
