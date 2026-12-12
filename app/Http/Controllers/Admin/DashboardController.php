<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Appointment;
use App\Models\Award;
use App\Models\Book;
use App\Models\ContactMessage;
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
use Illuminate\Database\Eloquent\Model;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $collections = [
            'Publications' => Publication::class,
            'Projects' => Project::class,
            'Research areas' => ResearchArea::class,
            'Courses' => Course::class,
            'Books' => Book::class,
            'Awards' => Award::class,
            'Activities' => Activity::class,
            'Gallery albums' => GalleryAlbum::class,
            'Photographs' => GalleryItem::class,
            'Degrees' => Degree::class,
            'Appointments' => Appointment::class,
            'Supervision levels' => Supervision::class,
        ];

        $counts = [];
        $published = [];

        foreach ($collections as $label => $model) {
            /** @var class-string<Model> $model */
            $counts[$label] = $model::query()->count();
            $published[$label] = $model::query()
                ->where('status', ContentStatus::Published->value)
                ->count();
        }

        $pending = Publication::query()
            ->where('status', ContentStatus::PendingVerification->value)
            ->count();

        return view('admin.dashboard', [
            'counts' => $counts,
            'published' => $published,
            'totalRecords' => array_sum($counts),
            'totalPublished' => array_sum($published),
            'unpublished' => $counts['Publications'] - $published['Publications'],
            'pendingVerification' => $pending,
            'unreadMessages' => ContactMessage::query()
                ->where('status', MessageStatus::New->value)
                ->count(),
            'recentPublications' => Publication::query()
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get(),
            'recentMessages' => ContactMessage::query()
                ->orderByDesc('created_at')
                ->limit(4)
                ->get(),
            'recentPhotographs' => GalleryItem::query()
                ->with('album')
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'profile' => Profile::current(),
        ]);
    }
}
