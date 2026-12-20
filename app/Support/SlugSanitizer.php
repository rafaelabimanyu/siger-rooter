<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Str;

class SlugSanitizer
{
    public function sanitize(string $raw): string
    {
        $slug = Str::slug($raw);
        $slug = (string) preg_replace('/(?:-(?:salin-judul|salin|copy|duplikat|duplicate)(?:-\d+)?)+$/i', '', $slug);
        $slug = trim($slug, '-');

        if (mb_strlen($slug) > 120) {
            $slug = trim(mb_substr($slug, 0, 120), '-');
        }

        return $slug !== '' ? $slug : 'artikel';
    }

    public function uniqueForArticle(string $raw, ?int $ignoreId = null): string
    {
        $base = $this->sanitize($raw);
        $candidate = $base;
        $suffix = 2;

        while (
            Article::query()
                ->where('slug', $candidate)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $suffixText = '-'.$suffix;
            $maxBaseLength = 120 - mb_strlen($suffixText);
            $truncatedBase = trim(mb_substr($base, 0, $maxBaseLength), '-');
            $candidate = ($truncatedBase !== '' ? $truncatedBase : 'artikel').$suffixText;
            $suffix++;
        }

        return $candidate;
    }
}
