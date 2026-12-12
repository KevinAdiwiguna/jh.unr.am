<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('data/projects.php');

        foreach ($rows as $index => $row) {
            [$start, $end] = $this->dates($row['period'] ?? '');

            Project::query()->updateOrCreate(
                ['title' => $row['title'], 'period_label' => $row['period'] ?? null],
                [
                    'description' => $row['description'] ?? null,
                    'funder' => $row['funder'] ?? null,
                    'collaborators' => $row['collaborators'] ?? null,
                    'period_label' => $row['period'] ?? null,
                    'start_date' => $start,
                    'end_date' => $end,
                    'project_status' => $row['status'] ?? 'completed',
                    'sort_order' => $index,
                    'status' => ContentStatus::Published,
                    'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                    'verified_at' => now(),
                    'published_at' => now(),
                ],
            );
        }
    }

    /**
     * Derive calendar dates from the printed period so projects can be ordered.
     * The printed period itself is kept verbatim in `period_label`.
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function dates(string $period): array
    {
        if (! preg_match_all('/\d{4}/', $period, $matches) || $matches[0] === []) {
            return [null, null];
        }

        $years = array_map('intval', $matches[0]);
        $start = sprintf('%d-01-01', min($years));
        $end = str_contains(mb_strtolower($period), 'present')
            ? null
            : sprintf('%d-12-31', max($years));

        return [$start, $end];
    }
}
