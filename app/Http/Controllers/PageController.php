<?php

namespace App\Http\Controllers;

use App\Services\SiteContent;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly SiteContent $content) {}

    public function home(string $locale): View
    {
        return $this->render('home', ['projects' => $this->content->featuredProjects($locale)]);
    }

    public function about(string $locale): View
    {
        return $this->render('about', $this->content->about($locale));
    }

    public function experience(): View
    {
        return $this->render('experience', ['jobs' => $this->content->experience()]);
    }

    public function projects(string $locale): View
    {
        return $this->render('projects', ['projects' => $this->content->projects($locale)]);
    }

    public function journal(string $locale): View
    {
        return $this->render('journal', ['posts' => $this->content->journal($locale)]);
    }

    public function cv(string $locale): View
    {
        return $this->render('cv', $this->content->cv($locale));
    }

    public function contact(): View
    {
        return $this->render('contact');
    }

    public function privacy(): View
    {
        return $this->render('privacy');
    }

    /** @param array<string, mixed> $data */
    private function render(string $page, array $data = []): View
    {
        return view('pages.'.$page, ['profile' => $this->content->profile(), ...$data]);
    }
}
