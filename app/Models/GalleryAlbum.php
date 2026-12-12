<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryAlbum extends Model
{
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_path',
        'period_label',
        'location',
        'event_date',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'sort_order' => 'integer',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function publishedItems(): HasMany
    {
        return $this->items()->published();
    }

    public function coverUrl(): ?string
    {
        if (filled($this->cover_path)) {
            return asset('storage/'.$this->cover_path);
        }

        $first = $this->relationLoaded('publishedItems')
            ? $this->publishedItems->first()
            : $this->publishedItems()->first();

        return $first?->imageUrl();
    }

    public function periodLine(): string
    {
        return $this->period_label
            ?? $this->event_date?->format('F Y')
            ?? '';
    }
}
