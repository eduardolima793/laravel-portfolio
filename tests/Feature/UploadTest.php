<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageProjects;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_small_raster_images_are_accepted_by_the_editor(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $project = Project::factory()->create();
        $action = TestAction::make('edit')->table($project);
        foreach ([UploadedFile::fake()->createWithContent('bad.svg', '<svg/>'), UploadedFile::fake()->image('big.png')->size(2200)] as $file) {
            Livewire::test(ManageProjects::class)->callAction($action, data: ['cover_path' => [$file]])->assertHasActionErrors(['cover_path']);
        }
        Livewire::test(ManageProjects::class)->callAction($action, data: ['cover_path' => [UploadedFile::fake()->image('cover.png')]])->assertHasNoActionErrors();
        Storage::disk('local')->assertExists($project->refresh()->cover_path);
        $this->get('/en/media/project/'.$project->id)->assertNotFound();
    }

    public function test_pdf_is_downloadable_only_in_a_published_locale(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $project = Project::factory()->create();
        $action = TestAction::make('edit')->table($project);
        Livewire::test(ManageProjects::class)->callAction($action, data: [
            'attachment_path' => [UploadedFile::fake()->createWithContent('example.pdf', "%PDF-1.4\n%%EOF")],
        ])->assertHasNoActionErrors();
        Storage::disk('local')->assertExists($project->refresh()->attachment_path);
        $this->get('/en/media/project-pdf/'.$project->id)->assertNotFound();
        $project->update(['status' => 'published', 'published_at' => now()->subMinute()]);
        $this->get('/en/media/project-pdf/'.$project->id)->assertDownload('attachment.pdf');
        $this->get('/de/media/project-pdf/'.$project->id)->assertNotFound();
    }
}
