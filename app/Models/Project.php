<?php

namespace App\Models;

class Project extends Publication
{
    protected $fillable = ['slug', 'title', 'summary', 'body', 'technologies', 'cover_path', 'attachment_path', 'external_url', 'repository_url', 'featured', 'status', 'published_at', 'sort_order'];

    protected function casts(): array
    {
        return ['title' => 'array', 'summary' => 'array', 'body' => 'array', 'technologies' => 'array', 'featured' => 'boolean', 'published_at' => 'datetime'];
    }

    protected const REQUIRED = ['title', 'summary', 'body'];

    /**
     * @return array{body: string, steps: list<array{title: string, description: string}>}
     */
    public function presentation(string $locale): array
    {
        $body = $this->text('body', $locale);
        $withoutWorkflow = ['body' => $body, 'steps' => []];
        if (! preg_match('/^```workflow[ \t]*\R(.*?)\R```[ \t]*(?=\r?$)/ms', $body, $match, PREG_OFFSET_CAPTURE)) {
            return $withoutWorkflow;
        }

        [$block, $offset] = $match[0];
        $lines = preg_split('/\R/u', trim($match[1][0]), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($lines) < 2 || count($lines) > 6) {
            return $withoutWorkflow;
        }

        $steps = [];
        foreach ($lines as $line) {
            [$title, $description] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($title === '' || $description === '') {
                return $withoutWorkflow;
            }
            $steps[] = compact('title', 'description');
        }

        return ['body' => substr_replace($body, '', $offset, strlen($block)), 'steps' => $steps];
    }
}
