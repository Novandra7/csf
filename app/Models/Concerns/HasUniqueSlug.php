<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /**
     * Slug for the value, suffixed with -2, -3, ... when another record already uses it.
     */
    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value) ?: 'item';
        $slug = $baseSlug;

        for ($suffix = 2; static::query()->where('slug', $slug)->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))->exists(); $suffix++) {
            $slug = "{$baseSlug}-{$suffix}";
        }

        return $slug;
    }
}
