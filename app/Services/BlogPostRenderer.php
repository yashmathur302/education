<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Turns a post's Markdown article into HTML for the blog post page.
 *
 * Articles live in resources/content/blog/{slug}.md.
 */
class BlogPostRenderer
{
    private const WORDS_PER_MINUTE = 200;

    public function toHtml(string $slug): string
    {
        $markdown = $this->markdown($slug);

        if ($markdown === '') {
            return '';
        }

        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Estimated reading time in whole minutes (at least one).
     */
    public function readingMinutes(string $slug): int
    {
        $wordCount = str_word_count(strip_tags($this->markdown($slug)));

        return max(1, (int) ceil($wordCount / self::WORDS_PER_MINUTE));
    }

    private function markdown(string $slug): string
    {
        $path = resource_path("content/blog/{$slug}.md");

        return File::exists($path) ? File::get($path) : '';
    }
}
