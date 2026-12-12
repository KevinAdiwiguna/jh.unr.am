<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Degree;
use Illuminate\Database\Seeder;

class DegreeSeeder extends Seeder
{
    public function run(): void
    {
        $degrees = [
            [
                'degree' => 'Ph.D.',
                'field' => 'Information Science and Telecommunications',
                'institution' => 'University of Pittsburgh',
                'location' => 'Pittsburgh, PA, United States',
                'start_year' => 1996,
                'end_year' => 2000,
                'thesis_title' => 'A Market-Based Model for the Bandwidth Management of IntServ-DiffServ QoS Interconnection',
            ],
            [
                'degree' => 'M.S.',
                'field' => 'Telecommunications',
                'institution' => 'University of Colorado Boulder, School of Engineering',
                'location' => 'Boulder, CO, United States',
                'start_year' => 1994,
                'end_year' => 1996,
                'thesis_title' => 'The Prospects for Mobile Satellite Communications and Broadband Satellite Communications: Technical and Regulatory Issues and Trend Analysis',
            ],
            [
                'degree' => 'B.S.',
                'field' => 'Mathematics',
                'institution' => 'Yonsei University, College of Science',
                'location' => 'Seoul, Republic of Korea',
                'start_year' => 1985,
                'end_year' => 1989,
                'thesis_title' => null,
            ],
        ];

        foreach ($degrees as $index => $degree) {
            Degree::query()->updateOrCreate(
                ['degree' => $degree['degree'], 'institution' => $degree['institution']],
                [
                    ...$degree,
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
