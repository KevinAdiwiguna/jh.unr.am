<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\ResearchArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResearchAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'title' => 'Technological innovation',
                'description' => 'How firms and industries generate, absorb, and recombine knowledge, and how innovation performance responds to strategy, collaboration, and diversification.',
                'keywords' => ['innovation performance', 'knowledge spillovers', 'R&D collaboration', 'patent analysis', 'technology diversification'],
            ],
            [
                'title' => 'Emerging technology',
                'description' => 'The economics and diffusion of new technological capabilities, including artificial intelligence, the Internet of Things, and smart-city infrastructure.',
                'keywords' => ['artificial intelligence', 'Internet of Things', 'smart cities', 'technology convergence', 'emerging technology'],
            ],
            [
                'title' => 'Science and technology policy',
                'description' => 'The design and evaluation of public programmes that shape research, innovation, and the diffusion of scientific knowledge.',
                'keywords' => ['R&D policy', 'research evaluation', 'government laboratories', 'innovation policy', 'appropriate technology'],
            ],
            [
                'title' => 'ICT policy',
                'description' => 'Regulation and governance of telecommunications, broadcasting, and digital platforms, and the effect of policy on market structure.',
                'keywords' => ['telecommunications policy', 'platform regulation', 'broadcasting', 'digital convergence', 'internet governance'],
            ],
            [
                'title' => 'Network economics',
                'description' => 'Pricing, interconnection, and market design in communication networks, including network neutrality and two-sided platform markets.',
                'keywords' => ['network neutrality', 'interconnection', 'pricing', 'network externalities', 'platform markets'],
            ],
            [
                'title' => 'Network performance and efficiency',
                'description' => 'Measurement of technical efficiency and productivity in ICT industries and the effects of integration, regulation, and standardisation.',
                'keywords' => ['efficiency analysis', 'meta-frontier analysis', 'productivity', 'standardisation', 'market performance'],
            ],
            [
                'title' => 'Spectrum allocation policy',
                'description' => 'Spectrum management, secondary trading, and the techno-economic analysis of wireless service provision.',
                'keywords' => ['spectrum management', 'secondary spectrum trading', 'cognitive radio', 'wireless networks', 'spectrum pricing'],
            ],
        ];

        foreach ($areas as $index => $area) {
            ResearchArea::query()->updateOrCreate(
                ['slug' => Str::slug($area['title'])],
                [
                    ...$area,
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
