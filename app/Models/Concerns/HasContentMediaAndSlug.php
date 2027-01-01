<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasContentMediaAndSlug
{
    public static function bootHasContentMediaAndSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $sourceField = $model->slugSourceField();
                $model->slug = static::generateUniqueSlug((string) ($model->{$sourceField} ?? 'konten'));
            } else {
                $model->slug = static::generateUniqueSlug((string) $model->slug);
            }
        });
    }

    protected function slugSourceField(): string
    {
        return 'title';
    }

    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'konten';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function resolveStoredUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        $disk = config('filesystems.uploads_disk', 'public');
        if ($disk === 'public') {
            return '/storage/' . ltrim($path, '/');
        }

        return Storage::disk($disk)->url($path);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveStoredUrl($this->attributes['image'] ?? null);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->resolveStoredUrl($this->attributes['file_attachment'] ?? null);
    }

    public static function deleteStoredFile(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk(config('filesystems.uploads_disk', 'public'))->delete($path);
    }
}
