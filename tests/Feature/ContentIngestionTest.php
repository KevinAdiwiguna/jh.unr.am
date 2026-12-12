<?php

use App\Models\Award;
use App\Models\Book;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('ingests the complete curriculum vitae record', function () {
    $this->seed();

    expect(Publication::query()->published()->count())->toBe(237)
        ->and(Project::query()->published()->count())->toBe(107)
        ->and(Award::query()->published()->count())->toBe(12)
        ->and(Book::query()->published()->count())->toBe(12)
        ->and(ResearchArea::query()->published()->count())->toBe(7);
});

it('links most publications to a research area', function () {
    $this->seed();

    $unclassified = Publication::query()->whereNull('research_area_id')->count();

    expect($unclassified)->toBeLessThan(30);
});

it('never invents an abstract for a transcribed record', function () {
    $this->seed();

    $withAbstract = Publication::query()->whereNotNull('abstract')->count();

    expect($withAbstract)->toBe(0);
});
