<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait Publishable
{
    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function isPublished(): bool
    {
        return $this->status === ContentStatus::Published;
    }

    public function statusLabel(): string
    {
        return $this->status?->label() ?? ContentStatus::Draft->label();
    }

    /**
     * Slug candidate used by models that expose a public URL.
     */
    public function slugSource(): string
    {
        return $this->title ?? $this->name ?? (string) $this->getKey();
    }

    protected static function bootPublishable(): void
    {
        static::creating(function (self $model): void {
            if (in_array('slug', $model->getFillable(), true) && empty($model->slug)) {
                $model->slug = static::uniqueSlug($model->slugSource());
            }

            if ($model->status === ContentStatus::Published) {
                $model->published_at ??= now();
            }
        });

        static::updating(function (self $model): void {
            if ($model->isDirty('status') && $model->status === ContentStatus::Published) {
                $model->published_at ??= now();
            }
        });
    }

    public static function uniqueSlug(string $source): string
    {
        $base = Str::slug(Str::limit($source, 90, ''));
        $base = $base !== '' ? $base : 'entry';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
