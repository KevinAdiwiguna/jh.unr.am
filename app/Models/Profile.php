<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use Publishable;

    protected $fillable = [
        'name',
        'slug',
        'title',
        'department',
        'institution',
        'location',
        'email',
        'office_phone',
        'mobile_phone',
        'fax',
        'office_address',
        'office_address_secondary',
        'bio_short',
        'bio_extended',
        'bio_full',
        'research_summary',
        'photo_path',
        'cv_path',
        'cv_version',
        'cv_updated_at',
        'orcid',
        'google_scholar_url',
        'linkedin_url',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
            'cv_updated_at' => 'date',
        ];
    }

    public function slugSource(): string
    {
        return $this->name ?? 'profile';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', (string) $this->name) ?: [];

        return collect($parts)
            ->filter()
            ->map(fn (string $part) => mb_substr($part, 0, 1))
            ->take(3)
            ->implode('');
    }

    public function cvUrl(): string
    {
        $path = $this->cv_path ?: config('site.cv.path');

        return filled($path)
            ? asset('storage/'.$path)
            : '#';
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'name' => config('site.fallback_name'),
            'status' => 'draft',
        ]);
    }
}
