<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;

final readonly class SlugService
{
    public final function generate(string $string, string $modelClass, string $field = 'slug'): string
    {
        $slug = Str::slug($string);
        $originalSlug = $slug;
        $counter = 1;

        while ($modelClass::query()->where($field, $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
