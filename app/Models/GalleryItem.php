<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    use Publishable;

    protected $fillable = [
        'gallery_album_id',
        'image_path',
        'alt',
        'caption',
        'credit',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<GalleryAlbum, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function imageUrl(): string
    {
        return asset('storage/'.$this->image_path);
    }

    public function getAlbumTitleAttribute(): string
    {
        return $this->album?->title ?? '—';
    }

    public function altText(): string
    {
        return filled($this->alt) ? (string) $this->alt : (string) ($this->caption ?? '');
    }
}
