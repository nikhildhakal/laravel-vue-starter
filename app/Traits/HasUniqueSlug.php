<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function (Model $model): void {
            if (empty($model->slug)) {
                $model->slug = static::uniqueSlug((string) $model->name);
            }
        });
    }

    /**
     * Soft-deleted records keep their slug, so they count as taken.
     */
    public static function uniqueSlug(string $name): string
    {
        $base = Str::substr(Str::slug($name), 0, 255);
        $slug = $base;

        for ($number = 2; $base !== '' && static::slugIsTaken($slug); $number++) {
            $suffix = '-'.$number;
            $slug = Str::substr($base, 0, 255 - strlen($suffix)).$suffix;
        }

        return $slug;
    }

    private static function slugIsTaken(string $slug): bool
    {
        return static::query()
            ->withoutGlobalScope(SoftDeletingScope::class)
            ->where('slug', $slug)
            ->exists();
    }
}
