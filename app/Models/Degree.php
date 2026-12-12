<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    use Publishable;

    protected $fillable = [
        'degree',
        'field',
        'institution',
        'location',
        'start_year',
        'end_year',
        'thesis_title',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function periodLabel(): string
    {
        if ($this->start_year && $this->end_year) {
            return $this->start_year.'–'.$this->end_year;
        }

        return (string) ($this->end_year ?? $this->start_year);
    }
}
