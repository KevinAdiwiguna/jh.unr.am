<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publication extends Model
{
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'authors',
        'type',
        'year',
        'venue',
        'volume',
        'issue',
        'pages',
        'publisher',
        'doi',
        'url',
        'abstract',
        'keywords',
        'citation_apa',
        'citation_ieee',
        'citation_bibtex',
        'research_area_id',
        'featured',
        'sort_order',
        'status',
        'source',
        'verified_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => PublicationType::class,
            'year' => 'integer',
            'keywords' => 'array',
            'featured' => 'boolean',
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
     * @return BelongsToMany<Author, $this>
     */
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class)
            ->withPivot('position')
            ->orderBy('author_publication.position')
            ->withTimestamps();
    }

    /**
     * @return BelongsTo<ResearchArea, $this>
     */
    public function researchArea(): BelongsTo
    {
        return $this->belongsTo(ResearchArea::class);
    }

    /**
     * @param  Builder<static>  $query
     * @param  array{search?: string, author?: string, year?: int|string, type?: string, area?: int|string, sort?: string}  $filters
     * @return Builder<static>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('venue', 'like', '%'.$search.'%')
                        ->orWhere('abstract', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['author'] ?? null, function (Builder $query, string $author): void {
                $query->where('authors', 'like', '%'.$author.'%');
            })
            ->when($filters['year'] ?? null, fn (Builder $query, mixed $year) => $query->where('year', (int) $year))
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($filters['area'] ?? null, fn (Builder $query, mixed $area) => $query->where('research_area_id', (int) $area));
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeSorted(Builder $query, string $sort = 'newest'): Builder
    {
        return $sort === 'oldest'
            ? $query->orderBy('year')->orderBy('title')
            : $query->orderByDesc('year')->orderBy('title');
    }

    public function authorsLine(): string
    {
        if (filled($this->authors)) {
            return (string) $this->authors;
        }

        if (! $this->relationLoaded('authors')) {
            $this->load('authors');
        }

        return $this->authors->pluck('name')->implode(', ');
    }

    public function venueLine(): string
    {
        $venue = $this->venue ?? '';

        if ($this->volume) {
            $venue .= ', '.$this->volume;
        }

        if ($this->issue) {
            $venue .= '('.$this->issue.')';
        }

        if ($this->pages) {
            $venue .= ', '.$this->pages;
        }

        return trim($venue, ', ');
    }

    public function hasAbstract(): bool
    {
        return filled($this->abstract);
    }

    public function apaCitation(): string
    {
        if (filled($this->citation_apa)) {
            return (string) $this->citation_apa;
        }

        $authors = $this->authorsLine() !== '' ? $this->authorsLine() : 'Hwang, J.';
        $volume = $this->volume ? ', '.$this->volume.($this->issue ? '('.$this->issue.')' : '') : '';

        return trim(sprintf(
            '%s (%d). %s. %s%s.',
            $authors,
            $this->year,
            rtrim((string) $this->title, '.'),
            (string) $this->venue,
            $volume,
        ));
    }

    public function ieeeCitation(): string
    {
        if (filled($this->citation_ieee)) {
            return (string) $this->citation_ieee;
        }

        $authors = $this->authorsLine() !== '' ? $this->authorsLine() : 'J. Hwang';
        $volume = $this->volume ? ', vol. '.$this->volume.($this->issue ? ', no. '.$this->issue : '') : '';

        return trim(sprintf(
            '%s, "%s," %s%s, %d.',
            $authors,
            rtrim((string) $this->title, '.'),
            (string) $this->venue,
            $volume,
            $this->year,
        ));
    }

    public function bibtexCitation(): string
    {
        if (filled($this->citation_bibtex)) {
            return (string) $this->citation_bibtex;
        }

        $firstAuthor = trim(explode(',', $this->authorsLine())[0] ?? 'Hwang');
        $key = preg_replace('/[^a-z0-9]+/', '', mb_strtolower($firstAuthor).$this->year) ?: 'hwang'.$this->year;

        $fields = collect([
            'author' => $this->authorsLine(),
            'title' => '{'.rtrim((string) $this->title, '.').'}',
            'journal' => (string) $this->venue,
            'year' => (string) $this->year,
            'volume' => (string) $this->volume,
            'number' => (string) $this->issue,
            'pages' => (string) $this->pages,
            'doi' => (string) $this->doi,
        ])->filter(fn (string $value) => $value !== '');

        $lines = $fields
            ->map(fn (string $value, string $name) => '  '.$name.' = {'.$value.'}')
            ->implode(",\n");

        return '@article{'.$key.",\n".$lines."\n}";
    }
}
