<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'objectives',
        'outcomes',
        'role',
        'funder',
        'collaborators',
        'period_label',
        'start_date',
        'end_date',
        'project_status',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isOngoing(): bool
    {
        return $this->project_status === 'ongoing';
    }
}
