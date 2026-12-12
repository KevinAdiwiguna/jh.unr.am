<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Contracts\View\View;

class ResearchAreaController extends Controller
{
    public function index(): View
    {
        $researchAreas = ResearchArea::query()
            ->published()
            ->withCount(['publications' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->get();

        return view('site.research.index', [
            'researchAreas' => $researchAreas,
        ]);
    }

    public function show(ResearchArea $researchArea): View
    {
        abort_unless($researchArea->isPublished(), 404);

        $publications = Publication::query()
            ->published()
            ->where('research_area_id', $researchArea->id)
            ->orderByDesc('year')
            ->limit(10)
            ->get();

        $projects = Project::query()
            ->published()
            ->limit(3)
            ->get();

        return view('site.research.show', [
            'researchArea' => $researchArea,
            'publications' => $publications,
            'projects' => $projects,
        ]);
    }
}
