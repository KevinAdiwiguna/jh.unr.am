<?php

namespace App\Models;

use App\Enums\AppointmentType;
use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use Publishable;

    protected $fillable = [
        'position',
        'organization',
        'location',
        'period_label',
        'start_date',
        'end_date',
        'is_current',
        'type',
        'description',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => AppointmentType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOfType(Builder $query, AppointmentType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    public function typeLabel(): string
    {
        return $this->type?->label() ?? '';
    }
}
