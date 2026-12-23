<?php

namespace App\Models;

class ProfileSetting extends Content
{
    protected static function booted(): void
    {
        static::saving(function (self $profile): void {
            if ($profile->isDirty('cv_public_path') || ! $profile->cv_public_path) {
                $profile->cv_approved = false;
            }
        });
    }

    protected $fillable = ['display_name', 'headline', 'bio', 'summary', 'location', 'linkedin_url', 'github_url', 'photo_path', 'cv_public_path', 'cv_approved', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['headline' => 'array', 'bio' => 'array', 'summary' => 'array', 'location' => 'array', 'cv_approved' => 'boolean', 'seo_title' => 'array', 'seo_description' => 'array'];
    }
}
