<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Publication;
use App\Services\PublicationBody;
use App\Services\SiteContent;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function __construct(private readonly SiteContent $content, private readonly PublicationBody $body) {}

    public function project(string $locale, string $slug): View
    {
        return $this->show(Project::class, $locale, $slug);
    }

    public function article(string $locale, string $slug): View
    {
        return $this->show(Post::class, $locale, $slug);
    }

    /** @param class-string<Publication> $type */
    private function show(string $type, string $locale, string $slug): View
    {
        $item = $type::published($locale)->where('slug', $slug)->firstOrFail();
        $availableLocales = [$locale];
        foreach (array_keys(config('app.site_locales')) as $candidate) {
            if ($candidate !== $locale && $type::published($candidate)->whereKey($item->id)->exists()) {
                $availableLocales[] = $candidate;
            }
        }

        return view('detail', [
            'profile' => $this->content->profile(),
            'item' => $item,
            'availableLocales' => $availableLocales,
            'article' => $item instanceof Post,
            'content' => $this->body->render($item, $locale),
        ]);
    }
}
