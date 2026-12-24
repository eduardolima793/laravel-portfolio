<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\ProfileSetting;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_and_context(): void
    {
        foreach (['en', 'pt', 'de', 'fr'] as $locale) {
            foreach (['', '/about', '/experience', '/projects', '/journal', '/contact', '/cv', '/privacy'] as $path) {
                $this->get("/$locale$path")->assertOk()->assertSee('rel="canonical" href="'.url("/$locale$path").'"', false)->assertSee('hreflang="pt-PT"', false);
            }
        }
        foreach (['/it', '/pt/other', '/pt/projects/missing', '/en/journal/missing', '/en/media/cv/1'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
    }

    public function test_sitemap_and_markdown(): void
    {
        $p = Post::factory()->create(['status' => 'published', 'body' => ['en' => '# Example <script>bad()</script> [link](javascript:alert(1))', 'pt' => 'Teste']]);
        $draft = Project::factory()->create();
        $partial = Project::factory()->create(['status' => 'published', 'title' => ['en' => 'Only English']]);
        $this->get('/en/journal/'.$p->slug)->assertOk()->assertSee('/pt/journal/'.$p->slug)->assertDontSee('<script>', false)->assertDontSee('javascript:', false);
        $this->get('/fr/journal/'.$p->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/pt/journal/'.$p->slug)->assertDontSee('/fr/journal/'.$p->slug)->assertDontSee($draft->slug)->assertDontSee('/pt/projects/'.$partial->slug)->assertSee('/en/projects/'.$partial->slug);
        $p->update(['title' => ['fr' => 'Exemple'], 'excerpt' => ['fr' => 'Résumé'], 'body' => ['fr' => 'Article en français']]);
        $this->get('/fr/journal/'.$p->slug)->assertOk()->assertSee('Article en français');
    }

    public function test_resume_is_private_until_approved(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('resumes/demo.pdf', "%PDF-1.4\n%%EOF");
        $profile = ProfileSetting::firstOrFail();
        $profile->update(['cv_public_path' => 'resumes/demo.pdf']);
        $this->get('/en/media/cv/1')->assertNotFound();
        $profile->update(['cv_approved' => true]);
        $this->get('/en/media/cv/1')->assertOk()->assertDownload('Eduardo-Lima.pdf');
    }

    public function test_project_workflows_are_rendered_as_text_in_the_current_locale(): void
    {
        $project = Project::factory()->create([
            'status' => 'published',
            'body' => [
                'en' => "Overview\n\n```workflow\nCollect | Receive the input\nProcess | <b>Summarise the input</b>\n```\n\nEnd of overview",
                'pt' => 'Descrição sem fluxo.',
            ],
        ]);

        $this->get('/en/projects/'.$project->slug)
            ->assertOk()
            ->assertSee('How it works')
            ->assertSee('Receive the input')
            ->assertSee('&lt;b&gt;Summarise the input&lt;/b&gt;', false)
            ->assertDontSee('language-workflow', false)
            ->assertSee('End of overview');
        $this->get('/pt/projects/'.$project->slug)
            ->assertOk()
            ->assertSee('Descrição sem fluxo.')
            ->assertDontSee('Receive the input');
    }

    public function test_home_shows_four_featured_projects_with_their_tools(): void
    {
        foreach (range(1, 5) as $index) {
            Project::factory()->create([
                'slug' => 'featured-example-'.$index,
                'technologies' => ['Test tool '.$index],
                'featured' => true,
                'sort_order' => $index,
                'status' => 'published',
            ]);
        }

        $this->get('/en')
            ->assertOk()
            ->assertSeeInOrder([
                '/en/projects/featured-example-1',
                'Test tool 1',
                '/en/projects/featured-example-4',
                'Test tool 4',
            ])
            ->assertDontSee('/en/projects/featured-example-5');
    }

    public function test_about_links_to_the_cv_and_leaves_case_studies_in_projects(): void
    {
        Project::factory()->create(['slug' => 'jarvis', 'status' => 'published']);
        Project::factory()->create(['slug' => 'pharmaceutical-bi-interface', 'status' => 'draft']);

        $this->get('/en/about')->assertOk()
            ->assertSee('/en/cv')
            ->assertDontSee('/en/projects/jarvis')
            ->assertDontSee('/en/projects/pharmaceutical-bi-interface');
        $this->get('/en/projects')->assertOk()
            ->assertSee('/en/projects/jarvis')
            ->assertDontSee('/en/projects/pharmaceutical-bi-interface');
        $this->get('/en/cv')->assertOk()->assertDontSee('/en/projects/jarvis');
    }

    public function test_home_loads_the_profile_once_without_querying_skills(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        try {
            $this->get('/en')->assertOk();
            $queries = array_column(DB::getQueryLog(), 'query');
        } finally {
            DB::disableQueryLog();
        }

        $profileQueries = array_filter($queries, fn (string $query): bool => str_contains($query, 'from `profile_settings`'));
        $skillQueries = array_filter($queries, fn (string $query): bool => str_contains($query, 'from `skills`'));
        $this->assertCount(1, $profileQueries);
        $this->assertSame([], $skillQueries);
    }
}
