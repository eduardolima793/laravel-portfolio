<?php

namespace App\Filament;

use App\Rules\PublicPdf;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Str;

class EditorialFields
{
    public static function translated(string $name, bool $required = true, bool $workflow = false): array
    {
        $fields = [];
        foreach (array_keys(config('app.site_locales')) as $lang) {
            $field = match ($name) {
                'body' => Textarea::make("$name.$lang")->rows(12)->maxLength(60000)->columnSpanFull()->helperText(
                    $workflow ? 'Markdown. Add an optional fenced workflow block with 2–6 lines, each formatted as Title | description.' : 'Markdown. Raw HTML is stripped.'
                ),
                'highlights' => Textarea::make("$name.$lang")->rows(4)->maxLength(4000)->helperText('Enter one bullet point per line.'),
                'description','bio','summary','excerpt','seo_description' => Textarea::make("$name.$lang")->rows(4)->maxLength(4000),
                default => TextInput::make("$name.$lang")->maxLength(255)
            };
            $fields[] = $field->label(Str::headline($name).' · '.strtoupper($lang))->required($required && in_array($lang, ['en', 'pt'], true));
        }

        return $fields;
    }

    public static function file(string $name): FileUpload
    {
        $directory = match ($name) {
            'cv_public_path' => 'resumes',
            'attachment_path' => 'attachments',
            default => 'images',
        };
        $pdf = $directory !== 'images';
        $upload = FileUpload::make($name)->disk('local')->visibility('private')->directory($directory)->preventFilePathTampering()->maxSize($pdf ? 5120 : 2048)->previewable(false);

        if ($pdf) {
            return $upload->acceptedFileTypes(['application/pdf'])->rules(['extensions:pdf', new PublicPdf])
                ->helperText($name === 'cv_public_path' ? 'Only upload a reviewed public CV. Confirm approval below.' : 'The PDF is available to visitors once this entry is published.');
        }

        return $upload->acceptedFileTypes(['image/jpeg', 'image/webp', 'image/png'])->rules(['image', 'extensions:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096']);
    }
}
