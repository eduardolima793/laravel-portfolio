<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Response;

class SiteIndexController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];
        foreach (array_keys(config('app.site_locales')) as $locale) {
            foreach (['home', 'about', 'experience', 'projects', 'journal', 'contact', 'cv', 'privacy'] as $name) {
                $urls[] = route($name, $locale);
            }
            foreach (['article' => Post::class, 'project' => Project::class] as $name => $model) {
                foreach ($model::published($locale)->pluck('slug') as $slug) {
                    $urls[] = route($name, [$locale, $slug]);
                }
            }
        }

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /livewire\nSitemap: ".url('sitemap.xml')."\n")->header('Content-Type', 'text/plain');
    }
}
