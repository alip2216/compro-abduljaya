<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Menghasilkan slug unik untuk model target dari input slug manual atau judul.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(
        string $modelClass,
        ?string $requestedSlug,
        string $fallbackTitle,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($requestedSlug !== null && trim($requestedSlug) !== '' ? $requestedSlug : $fallbackTitle);

        if ($base === '') {
            $base = 'item';
        }

        $candidate = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $candidate)
                ->when($ignoreId !== null, static fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }
}
