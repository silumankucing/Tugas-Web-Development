<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function (Model $model): void {
            $source = $model->getAttribute('slug')
                ?: $model->getAttribute('title')
                ?: $model->getAttribute('name');

            $slug = Str::slug((string) $source);

            if ($slug === '') {
                $slug = Str::random(8);
            }

            $model->setAttribute(
                'slug',
                static::uniqueSlug($slug, $model->getKey())
            );
        });
    }

    protected static function uniqueSlug(string $slug, mixed $ignoreId = null): string
    {
        $base = $slug;
        $suffix = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()
        ) {
            $slug = $base.'-'.(++$suffix);
        }

        return $slug;
    }
}
