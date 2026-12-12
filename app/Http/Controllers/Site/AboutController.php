<?php

namespace App\Http\Controllers\Site;

use App\Enums\AppointmentType;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Appointment;
use App\Models\Award;
use App\Models\Book;
use App\Models\Degree;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $appointments = Appointment::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        $groupedAppointments = collect(AppointmentType::cases())
            ->mapWithKeys(fn (AppointmentType $type) => [
                $type->value => [
                    'label' => $type->label(),
                    'items' => $appointments->where('type', $type)->values(),
                ],
            ])
            ->filter(fn (array $group) => $group['items']->isNotEmpty());

        return view('site.about', [
            'profile' => Profile::current(),
            'degrees' => Degree::query()->published()->orderByDesc('end_year')->get(),
            'appointmentGroups' => $groupedAppointments,
            'awards' => Award::query()->published()->orderByDesc('year')->get(),
            'activities' => Activity::query()->published()->orderByDesc('activity_date')->limit(12)->get(),
            'books' => Book::query()->published()->orderByDesc('year')->get(),
            'awardsByYear' => $this->groupByYear(Award::query()->published()->orderByDesc('year')->get()),
        ]);
    }

    /**
     * @param  Collection<int, Award>  $awards
     * @return array<int, Collection<int, Award>>
     */
    private function groupByYear(Collection $awards): array
    {
        return $awards
            ->groupBy(fn (Award $award) => (int) $award->year)
            ->sortKeysDesc()
            ->all();
    }
}
