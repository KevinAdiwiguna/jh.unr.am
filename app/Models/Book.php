<?php

namespace App\Models;

use App\Enums\BookType;
use App\Enums\ContentStatus;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'authors',
        'publisher',
        'year',
        'isbn',
        'cover_path',
        'description',
        'url',
        'book_type',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'book_type' => BookType::class,
            'year' => 'integer',
            'status' => ContentStatus::class,
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }
}
