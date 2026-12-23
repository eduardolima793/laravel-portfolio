<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection as GroupedCollection;

class SiteContent
{
    public function profile(): ProfileSetting
    {
        return ProfileSetting::firstOrFail();
    }

    /**
     * @return array{jobs: Collection<int, Experience>, projects: Collection<int, Project>, posts: Collection<int, Post>}
     */
    public function home(string $locale): array
    {
        return [
            'jobs' => Experience::visible()->limit(2)->get(),
            'projects' => $this->projectQuery($locale)->where('featured', true)->limit(4)->get(),
            'posts' => $this->postQuery($locale)->limit(3)->get(),
        ];
    }

    /**
     * @return array{skills: GroupedCollection<string, Collection<int, Skill>>, education: Collection<int, Education>, certificates: Collection<int, Certification>, aboutProjects: Collection<int, Project>}
     */
    public function about(string $locale): array
    {
        return [
            ...$this->profileDetails($locale),
            'aboutProjects' => Project::published($locale)
                ->whereIn('slug', ['jarvis', 'pharmaceutical-bi-interface'])
                ->orderBy('sort_order')
                ->get(),
        ];
    }

    /**
     * @return array{skills: GroupedCollection<string, Collection<int, Skill>>, education: Collection<int, Education>, certificates: Collection<int, Certification>, jobs: Collection<int, Experience>}
     */
    public function cv(string $locale): array
    {
        return [...$this->profileDetails($locale), 'jobs' => $this->experience()];
    }

    /** @return Collection<int, Experience> */
    public function experience(): Collection
    {
        return Experience::visible()->get();
    }

    /** @return Collection<int, Project> */
    public function projects(string $locale): Collection
    {
        return $this->projectQuery($locale)->get();
    }

    /** @return Paginator<int, Post> */
    public function journal(string $locale): Paginator
    {
        return $this->postQuery($locale)->simplePaginate(8);
    }

    /**
     * @return array{skills: GroupedCollection<string, Collection<int, Skill>>, education: Collection<int, Education>, certificates: Collection<int, Certification>}
     */
    private function profileDetails(string $locale): array
    {
        return [
            'skills' => Skill::visible()->get()->groupBy(fn (Skill $skill): string => $skill->text('category', $locale)),
            'education' => Education::visible()->get(),
            'certificates' => Certification::visible()->get(),
        ];
    }

    /** @return Builder<Project> */
    private function projectQuery(string $locale): Builder
    {
        return Project::published($locale)->orderBy('sort_order')->latest('published_at');
    }

    /** @return Builder<Post> */
    private function postQuery(string $locale): Builder
    {
        return Post::published($locale)->latest('published_at')->latest('id');
    }
}
