<?php

namespace App\Http\Controllers\Site;

use App\Enums\AcademicLevel;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Supervision;
use Illuminate\Contracts\View\View;

class TeachingController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()->published()->orderBy('sort_order')->get();

        return view('site.teaching.index', [
            'courses' => $courses,
            'groups' => collect(AcademicLevel::cases())
                ->mapWithKeys(fn (AcademicLevel $level) => [
                    $level->value => [
                        'label' => $level->label(),
                        'courses' => $courses->where('level', $level)->values(),
                    ],
                ]),
            'supervisions' => Supervision::query()->published()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Course $course): View
    {
        abort_unless($course->isPublished(), 404);

        return view('site.teaching.show', ['course' => $course]);
    }
}
