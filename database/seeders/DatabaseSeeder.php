<?php

namespace Database\Seeders;

use App\Models\ProfileSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sample = ['en' => 'Example portfolio', 'pt' => 'Portefólio de exemplo', 'de' => 'Beispielportfolio', 'fr' => 'Portfolio d’exemple'];
        ProfileSetting::firstOrCreate(['id' => 1], [
            'display_name' => 'Eduardo Lima',
            'headline' => $sample,
            'bio' => $sample,
            'location' => $sample,
            'summary' => $sample,
            'seo_title' => $sample,
            'seo_description' => $sample,
        ]);
    }
}
