<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('data/activities.php');

        foreach ($rows as $index => $row) {
            $type = ActivityType::tryFrom($row['type'] ?? '') ?? ActivityType::Institutional;

            Activity::query()->updateOrCreate(
                ['title' => $row['title'], 'period_label' => $row['period_label'] ?? null],
                [
                    'type' => $type,
                    'venue' => $row['venue'] ?? null,
                    'activity_date' => $row['date'] ?? null,
                    'period_label' => $row['period_label'] ?? null,
                    'description' => $row['description'] ?? null,
                    'sort_order' => $index,
                    'status' => ContentStatus::Published,
                    'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                    'verified_at' => now(),
                    'published_at' => now(),
                ],
            );
        }
    }
}
