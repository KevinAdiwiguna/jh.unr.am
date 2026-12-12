<?php

namespace Database\Seeders;

use App\Enums\AcademicLevel;
use App\Enums\ContentStatus;
use App\Enums\SupervisionAvailability;
use App\Models\Supervision;
use Illuminate\Database\Seeder;

class SupervisionSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'level' => AcademicLevel::Doctoral,
                'topics' => ['Technological innovation', 'Science and technology policy', 'Smart city governance', 'Network economics'],
            ],
            [
                'level' => AcademicLevel::Graduate,
                'topics' => ['Technology management', 'ICT policy', 'Innovation measurement', 'Emerging technology'],
            ],
            [
                'level' => AcademicLevel::Undergraduate,
                'topics' => ['Technology and policy analysis', 'Appropriate technology', 'Digital infrastructure'],
            ],
        ];

        foreach ($levels as $index => $level) {
            Supervision::query()->updateOrCreate(
                ['level' => $level['level']],
                [
                    'topics' => $level['topics'],
                    // Capacity and current supervision counts are deliberately null
                    // until the office confirms them; the public page will not show
                    // a quota that has not been verified.
                    'capacity' => null,
                    'current_count' => null,
                    'availability' => SupervisionAvailability::ContactForInquiry,
                    'application_period' => null,
                    'contact_email' => 'junhwang@snu.ac.kr',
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
