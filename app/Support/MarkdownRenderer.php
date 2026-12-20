<?php

namespace App\Support;

use Illuminate\Support\Str;

class MarkdownRenderer
{
    public function toHtml(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    public function readingTimeMinutes(string $markdown): int
    {
        $plain = trim(strip_tags($this->toHtml($markdown)));

        if ($plain === '') {
            return 1;
        }

        $wordCount = str_word_count($plain);

        return max(1, (int) ceil($wordCount / 200));
    }
}
