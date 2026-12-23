<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Publication;
use Illuminate\Support\Str;

class PublicationBody
{
    /**
     * @return array{html: string, steps: list<array{title: string, description: string}>}
     */
    public function render(Publication $publication, string $locale): array
    {
        $body = $publication->text('body', $locale);
        $workflow = $publication instanceof Project ? $this->extractWorkflow($body) : null;

        return [
            'html' => Str::markdown($workflow['body'] ?? $body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
                'max_nesting_level' => 20,
                'renderer' => ['soft_break' => "<br>\n"],
            ]),
            'steps' => $workflow['steps'] ?? [],
        ];
    }

    /**
     * @return array{body: string, steps: list<array{title: string, description: string}>}|null
     */
    private function extractWorkflow(string $body): ?array
    {
        if (! preg_match('/^```workflow[ \t]*\R(.*?)\R```[ \t]*(?=\r?$)/ms', $body, $match, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        [$block, $offset] = $match[0];
        $lines = preg_split('/\R/u', trim($match[1][0]), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($lines) < 2 || count($lines) > 6) {
            return null;
        }

        $steps = [];
        foreach ($lines as $line) {
            [$title, $description] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($title === '' || $description === '') {
                return null;
            }
            $steps[] = compact('title', 'description');
        }

        return ['body' => substr_replace($body, '', $offset, strlen($block)), 'steps' => $steps];
    }
}
