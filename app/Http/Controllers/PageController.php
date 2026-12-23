<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public const PAGES = ['about', 'experience', 'projects', 'journal', 'contact', 'cv', 'privacy'];

    public function page(string $locale): View
    {
        app()->setLocale($locale);
        $page = request()->route()->getName();
        $data = [];
        if (in_array($page, ['home', 'about', 'cv'])) {
            $data['skills'] = Skill::visible()->get()->groupBy(fn (Skill $skill): string => $skill->text('category'));
        }
        if (in_array($page, ['home', 'experience', 'cv'])) {
            $data['jobs'] = Experience::visible()->when($page === 'home', fn ($q) => $q->limit(2))->get();
        }
        if (in_array($page, ['cv', 'about'])) {
            $data['education'] = Education::visible()->get();
            $data['certificates'] = Certification::visible()->get();
        }
        if ($page === 'about') {
            $data['aboutProjects'] = Project::published($locale)
                ->whereIn('slug', ['jarvis', 'pharmaceutical-bi-interface'])
                ->orderBy('sort_order')
                ->get();
        }
        if (in_array($page, ['home', 'projects'])) {
            $data['projects'] = Project::published($locale)->when($page === 'home', fn ($q) => $q->where('featured', true)->limit(4))->orderBy('sort_order')->latest('published_at')->get();
        }
        if (in_array($page, ['home', 'journal'])) {
            $posts = Post::published($locale)->latest('published_at')->latest('id');
            $data['posts'] = $page === 'home' ? $posts->limit(3)->get() : $posts->simplePaginate(8);
        }

        return view('pages.'.$page, $data);
    }

    public function sitemap(): Response
    {
        $urls = [];
        foreach (array_keys(config('app.site_locales')) as $locale) {
            foreach (['home', ...self::PAGES] as $name) {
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
