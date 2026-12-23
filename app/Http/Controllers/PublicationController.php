<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        app()->setLocale($locale);
        $type = request()->routeIs('article') ? Post::class : Project::class;
        $item = $type::published($locale)->where('slug', $slug)->firstOrFail();
        $availableLocales = [$locale];
        foreach (array_keys(config('app.site_locales')) as $candidate) {
            if ($candidate !== $locale && $type::published($candidate)->whereKey($item->id)->exists()) {
                $availableLocales[] = $candidate;
            }
        }

        return view('detail', compact('item', 'availableLocales'));
    }
}
