<?php

namespace App\Models;

use App\Enums\AcademicLevel;
use App\Enums\ContentStatus;
use App\Enums\SupervisionAvailability;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Supervision extends Model
{
    use Publishable;

    protected $fillable = [
        'level',
        'capacity',
        'current_count',
        'availability',
        'topics',
        'eligibility',
        'application_instructions',
        'application_period',
        'contact_email',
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
            'availability' => SupervisionAvailability::class,
            'topics' => 'array',
            'capacity' => 'integer',
            'current_count' => 'integer',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function availableSlots(): ?int
    {
        if ($this->capacity === null || $this->current_count === null) {
            return null;
        }

        return max(0, $this->capacity - $this->current_count);
    }

    /**
     * Capacity figures are only shown once an administrator has confirmed them.
     */
    public function showsCapacity(): bool
    {
        return $this->capacity !== null && $this->current_count !== null && $this->verified_at !== null;
    }
}
