<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageCertifications;
use App\Filament\Resources\Pages\ManageContactMessages;
use App\Filament\Resources\Pages\ManageEducations;
use App\Filament\Resources\Pages\ManageExperiences;
use App\Filament\Resources\Pages\ManagePosts;
use App\Filament\Resources\Pages\ManageProfileSettings;
use App\Filament\Resources\Pages\ManageSkills;
use App\Models\ContactMessage;
use App\Models\ProfileSetting;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_forms_render_and_validate(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ([ManagePosts::class, ManageSkills::class, ManageEducations::class, ManageExperiences::class, ManageCertifications::class] as $page) {
            Livewire::test($page)->mountAction('create')->assertActionMounted('create');
        }
        Livewire::test(ManagePosts::class)->callAction('create', data: ['title' => ['en' => 'Only English']])->assertHasActionErrors(['title.pt', 'body.en']);
    }

    public function test_public_pdf_must_be_reviewed_on_replacement(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $profile = ProfileSetting::firstOrFail();
        $action = TestAction::make('edit')->table($profile);
        Livewire::test(ManageProfileSettings::class)->callAction($action, data: ['cv_public_path' => [UploadedFile::fake()->createWithContent('invalid.pdf', 'not a pdf')]])->assertHasActionErrors(['cv_public_path']);
        Livewire::test(ManageProfileSettings::class)->callAction($action, data: ['cv_public_path' => [UploadedFile::fake()->createWithContent('approved.pdf', "%PDF-1.4\n%%EOF")]])->assertHasNoActionErrors();
        $this->get('/pt/media/cv/1')->assertNotFound();
        $profile->refresh();
        $this->assertNotNull($profile->cv_public_path);
        Livewire::test(ManageProfileSettings::class)->callAction($action, data: ['cv_approved' => true])->assertHasNoActionErrors();
        $this->get('/pt/media/cv/1')->assertDownload('Eduardo-Lima.pdf');
    }

    public function test_admin_reads_and_removes_a_message(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $record = ContactMessage::create(['name' => 'Test', 'email' => 'visitor@example.test', 'message' => 'Example', 'privacy_ack_at' => now()]);
        Livewire::test(ManageContactMessages::class)->callAction(TestAction::make('view')->table($record));
        $this->assertNotNull($record->refresh()->read_at);
        Livewire::test(ManageContactMessages::class)->callAction(TestAction::make('delete')->table($record));
        $this->assertModelMissing($record);
    }
}
