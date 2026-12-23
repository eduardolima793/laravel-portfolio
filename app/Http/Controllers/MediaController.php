<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ProfileSetting;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function __invoke(string $locale, string $type, int $id): StreamedResponse
    {
        $path = match ($type) {
            'cv' => ProfileSetting::where('cv_approved', true)->findOrFail($id)->cv_public_path,
            'photo' => ProfileSetting::findOrFail($id)->photo_path,
            'project' => Project::published($locale)->findOrFail($id)->cover_path,
            'article' => Post::published($locale)->findOrFail($id)->cover_path,
            'project-pdf' => Project::published($locale)->findOrFail($id)->attachment_path,
            'article-pdf' => Post::published($locale)->findOrFail($id)->attachment_path,
            default => abort(404)
        };
        $disk = Storage::disk('local');
        $directory = match ($type) {
            'cv' => 'resumes',
            'project-pdf', 'article-pdf' => 'attachments',
            default => 'images',
        };
        $pdf = $directory !== 'images';
        abort_unless($path && dirname($path) === $directory && $disk->exists($path), 404);
        abort_unless(in_array($disk->mimeType($path), $pdf ? ['application/pdf'] : ['image/jpeg', 'image/webp', 'image/png'], true), 404);

        $name = $pdf ? ($type === 'cv' ? 'Eduardo-Lima.pdf' : 'attachment.pdf') : null;

        return $disk->response($path, $name, ['Cache-Control' => 'private, no-store'], $pdf ? 'attachment' : 'inline');
    }
}
