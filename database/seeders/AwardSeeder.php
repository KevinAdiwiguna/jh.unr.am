<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Award;
use Illuminate\Database\Seeder;

class AwardSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('data/awards.php');

        foreach ($rows as $index => $row) {
            Award::query()->updateOrCreate(
                ['title' => $row['title'], 'year' => $row['year'] ?? null],
                [
                    'organization' => $row['organization'] ?? null,
                    'category' => $row['category'] ?? null,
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
