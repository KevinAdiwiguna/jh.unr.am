<?php

namespace App\Models;

use App\Enums\AcademicLevel;
use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use Publishable;

    protected $fillable = [
        'code',
        'title',
        'slug',
        'level',
        'semester',
        'description',
        'objectives',
        'language',
        'syllabus_path',
        'materials_path',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'level' => AcademicLevel::class,
            'objectives' => 'array',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
