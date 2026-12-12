<?php

namespace App\Http\Controllers\Site;

use App\Enums\PublicationType;
use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'author' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:2100'],
            'type' => ['nullable', 'string', 'in:'.implode(',', array_keys(PublicationType::options()))],
            'area' => ['nullable', 'integer'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);

        $filters = [
            'search' => $validated['search'] ?? null,
            'author' => $validated['author'] ?? null,
            'year' => $validated['year'] ?? null,
            'type' => $validated['type'] ?? null,
            'area' => $validated['area'] ?? null,
            'sort' => $validated['sort'] ?? 'newest',
        ];

        $publications = Publication::query()
            ->published()
            ->filter($filters)
            ->sorted($filters['sort'])
            ->paginate(config('site.publication_per_page'))
            ->withQueryString();

        $years = Publication::query()
            ->published()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $typeCounts = Publication::query()
            ->published()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('site.publications.index', [
            'publications' => $publications,
            'years' => $years,
            'types' => PublicationType::options(),
            'typeCounts' => $typeCounts,
            'researchAreas' => ResearchArea::query()->published()->orderBy('sort_order')->get(),
            'filters' => $filters,
            'total' => $publications->total(),
        ]);
    }

    public function show(Publication $publication): View
    {
        abort_unless($publication->isPublished(), 404);

        return view('site.publications.show', [
            'publication' => $publication,
            'related' => Publication::query()
                ->published()
                ->where('research_area_id', $publication->research_area_id)
                ->whereKeyNot($publication->getKey())
                ->orderByDesc('year')
                ->limit(4)
                ->get(),
        ]);
    }

    public function panel(Publication $publication): View
    {
        abort_unless($publication->isPublished(), 404);

        return view('site.publications.panel', ['publication' => $publication]);
    }
}
