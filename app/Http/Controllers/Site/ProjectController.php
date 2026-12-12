<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:ongoing,completed'],
            'partner' => ['nullable', 'string', 'max:120'],
            'period' => ['nullable', 'integer', 'min:1990', 'max:2100'],
        ]);

        $projects = Project::query()
            ->published()
            ->when($validated['search'] ?? null, fn ($query, string $search) => $query->where('title', 'like', '%'.$search.'%'))
            ->when($validated['status'] ?? null, fn ($query, string $status) => $query->where('project_status', $status))
            ->when($validated['partner'] ?? null, fn ($query, string $partner) => $query
                ->where('funder', 'like', '%'.$partner.'%')
                ->orWhere('collaborators', 'like', '%'.$partner.'%'))
            ->when($validated['period'] ?? null, fn ($query, int $year) => $query
                ->whereYear('start_date', '<=', $year)
                ->where(fn ($query) => $query->whereNull('end_date')->orWhereYear('end_date', '>=', $year)))
            ->orderByDesc('start_date')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('site.projects.index', [
            'projects' => $projects,
            'filters' => $validated,
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->isPublished(), 404);

        return view('site.projects.show', ['project' => $project]);
    }
}
