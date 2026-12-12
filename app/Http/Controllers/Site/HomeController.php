<?php

namespace App\Http\Controllers\Site;

use App\Enums\AppointmentType;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Award;
use App\Models\Course;
use App\Models\Degree;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Models\Supervision;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::current();

        $researchAreas = ResearchArea::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $featuredPublications = Publication::query()
            ->published()
            ->where('featured', true)
            ->orderByDesc('year')
            ->limit(3)
            ->get();

        $recentPublications = Publication::query()
            ->published()
            ->orderByDesc('year')
            ->orderBy('title')
            ->limit(4)
            ->get();

        $degrees = Degree::query()->published()->orderByDesc('end_year')->get();

        $academicAppointments = Appointment::query()
            ->published()
            ->ofType(AppointmentType::Academic)
            ->orderByDesc('start_date')
            ->get();

        $projects = Project::query()
            ->published()
            ->orderByDesc('start_date')
            ->limit(3)
            ->get();

        $awards = Award::query()->published()->orderByDesc('year')->limit(3)->get();

        $courses = Course::query()->published()->orderBy('sort_order')->limit(3)->get();

        $supervisions = Supervision::query()->published()->orderBy('sort_order')->get();

        $galleryItems = GalleryItem::query()
            ->published()
            ->whereHas('album', fn ($query) => $query->published())
            ->with('album')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $galleryAlbums = GalleryAlbum::query()->published()->count();

        return view('site.home', [
            'profile' => $profile,
            'researchAreas' => $researchAreas,
            'featuredPublications' => $featuredPublications,
            'recentPublications' => $recentPublications,
            'degrees' => $degrees,
            'academicAppointments' => $academicAppointments,
            'projects' => $projects,
            'awards' => $awards,
            'courses' => $courses,
            'supervisions' => $supervisions,
            'galleryItems' => $galleryItems,
            'galleryAlbums' => $galleryAlbums,
            'stats' => $this->stats(),
        ]);
    }

    /**
     * @return array{years: int, publications: int, projects: int, affiliations: int}
     */
    private function stats(): array
    {
        return [
            'years' => max(0, (int) now()->year - 2000),
            'publications' => Publication::query()->published()->count(),
            'projects' => Project::query()->published()->count(),
            'affiliations' => Appointment::query()
                ->published()
                ->distinct()
                ->count('organization'),
        ];
    }
}
