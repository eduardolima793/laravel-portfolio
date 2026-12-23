<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageProjects;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditorialTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_get_access(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        foreach (['', '/projects', '/skills', '/education', '/certifications', '/profile-settings', '/experiences', '/posts', '/contact-messages'] as $path) {
            $this->actingAs($user)->get('/admin'.$path)->assertOk();
        }
        $this->get('/register')->assertNotFound();
    }

    public function test_editor_creates_edits_and_deletes_a_bilingual_project(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $data = ['slug' => 'fixture', 'title' => ['en' => 'Original', 'pt' => 'Inicial'], 'summary' => ['en' => 'Sample', 'pt' => 'Teste'], 'body' => ['en' => 'Body', 'pt' => 'Corpo'], 'technologies' => ['PHP'], 'status' => 'published', 'published_at' => now()->subDay()->toDateTimeString(), 'sort_order' => 1];
        $editor = Livewire::test(ManageProjects::class);
        $editor->callAction('create', data: $data)->assertHasNoActionErrors();
        $project = Project::whereSlug('fixture')->firstOrFail();
        $this->get('/pt/projects/fixture')->assertOk()->assertSee('Inicial');
        $data['title'] = ['en' => 'Edited', 'pt' => 'Revisto'];
        $editor->callAction(TestAction::make('edit')->table($project), data: $data)->assertHasNoActionErrors();
        $this->get('/en/projects/fixture')->assertOk()->assertSee('Edited');
        $this->get('/pt/projects/fixture')->assertSee('Revisto');
        $editor->callAction(TestAction::make('delete')->table($project));
        $this->assertModelMissing($project);
    }

    public function test_only_non_blank_json_strings_are_publishable_in_each_language(): void
    {
        $project = Project::factory()->create(['status' => 'published']);
        foreach (['title', 'summary', 'body'] as $field) {
            foreach ([null, false, 42, [], ['nested' => 'text'], '', " \t\r\n"] as $invalid) {
                $project->update([$field => ['en' => 'Valid', 'pt' => $invalid]]);
                $this->assertFalse(Project::published('pt')->whereKey($project)->exists());
                $this->assertTrue(Project::published('en')->whereKey($project)->exists());
            }
            $project->update([$field => ['en' => 'Valid', 'pt' => " \n Ação 🚀"]]);
            $this->assertTrue(Project::published('pt')->whereKey($project)->exists());
        }
    }

    public function test_unavailable_translations_future_and_drafts_are_hidden(): void
    {
        foreach (['projects' => Project::class, 'journal' => Post::class] as $section => $class) {
            $item = $class::factory()->create();
            $path = "/$section/$item->slug";
            $this->get('/en'.$path)->assertNotFound();
            $item->update(['status' => 'published', 'published_at' => now()->addDay()]);
            $this->get('/pt'.$path)->assertNotFound();
            $item->update(['published_at' => now(), 'body' => ['en' => 'Text', 'pt' => ' ']]);
            $this->get('/en'.$path)->assertOk();
            $this->get('/pt'.$path)->assertNotFound();
        }
    }
}
