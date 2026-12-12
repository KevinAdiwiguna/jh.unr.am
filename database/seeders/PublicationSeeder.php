<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PublicationSeeder extends Seeder
{
    /**
     * Source files map to a publication type. The CV groups publications by
     * outlet, so the type is known from the section an entry was printed in.
     *
     * @var array<string, string>
     */
    private array $sources = [
        'international_journals.php' => PublicationType::InternationalJournal->value,
        'domestic_journals.php' => PublicationType::DomesticJournal->value,
        'international_conferences.php' => PublicationType::InternationalConference->value,
        'domestic_conferences.php' => PublicationType::DomesticConference->value,
    ];

    /**
     * Editorial selection for the homepage. Titles are matched, never invented.
     *
     * @var array<int, string>
     */
    private array $featuredTitles = [
        'The diffusion of scientific discoveries in government laboratories: The role of patents filed by government scientists',
        'Related and unrelated product diversification and collaboration strategies: Comparison between the pharmaceutical and biopharmaceutical industries',
        'The Nexus of Artificial Intelligence and Green Innovation: A Cross-Density Analysis at the Country Level',
    ];

    public function run(): void
    {
        foreach ($this->sources as $file => $type) {
            $rows = require database_path('data/'.$file);

            foreach ($rows as $row) {
                Publication::query()->updateOrCreate(
                    [
                        'title' => $row['title'],
                        'year' => (int) $row['year'],
                        'type' => $type,
                    ],
                    [
                        'authors' => $row['authors'] ?? null,
                        'venue' => $row['venue'] ?? null,
                        'volume' => $row['volume'] ?? null,
                        'issue' => $row['issue'] ?? null,
                        'pages' => $row['pages'] ?? null,
                        'publisher' => $row['publisher'] ?? null,
                        'doi' => $row['doi'] ?? null,
                        'url' => $row['url'] ?? null,
                        'abstract' => null,
                        'status' => ContentStatus::Published,
                        'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                        'verified_at' => now(),
                        'published_at' => now(),
                    ],
                );
            }
        }

        $this->assignResearchAreas();
        $this->markFeatured();
    }

    /**
     * Classify each publication into one of the seven research areas declared in
     * the CV. This is an editorial classification of existing records, not new
     * academic content; administrators can override any assignment.
     */
    private function assignResearchAreas(): void
    {
        $areas = ResearchArea::query()->get()->keyBy('slug');

        $rules = [
            'spectrum-allocation-policy' => ['spectrum', 'cognitive radio', 'radio', 'wireless', 'enum service', 'numbering'],
            'network-economics' => ['network neutral', 'interconnection', 'diffserv', 'intserv', 'qos', 'bandwidth', 'pricing', 'p2p', 'peer-to-peer', 'two-sided', 'portal market', 'platform'],
            'network-performance-and-efficiency' => ['efficien', 'productivity', 'meta-frontier', 'frontier', 'market performance', 'standardisation', 'standardization'],
            'ict-policy' => ['telecommunication', 'broadcast', 'internet', 'ict ', 'regulation', 'convergence', 'media', 'content', 'mobile', 'cable'],
            'science-and-technology-policy' => ['policy', 'government', 'public r&d', 'national r&d', 'funding', 'appropriate technology', 'sustainable development'],
            'emerging-technology' => ['artificial intelligence', ' ai ', 'iot', 'internet of things', 'smart city', 'smart cities', 'autonomous', 'electric vehicle', 'green technology', 'blockchain', 'cloud', '3-d', 'big data'],
            'technological-innovation' => ['innovation', 'r&d', 'patent', 'knowledge', 'technology', 'firm', 'diversification', 'collaboration', 'convergence', 'crowdfunding'],
        ];

        Publication::query()
            ->whereNull('research_area_id')
            ->chunkById(200, function ($publications) use ($areas, $rules): void {
                foreach ($publications as $publication) {
                    $haystack = ' '.mb_strtolower($publication->title.' '.$publication->venue).' ';

                    foreach ($rules as $slug => $keywords) {
                        foreach ($keywords as $keyword) {
                            if (Str::contains($haystack, $keyword) && $areas->has($slug)) {
                                $publication->forceFill(['research_area_id' => $areas[$slug]->id])->save();

                                continue 3;
                            }
                        }
                    }
                }
            });
    }

    private function markFeatured(): void
    {
        foreach ($this->featuredTitles as $title) {
            Publication::query()->where('title', $title)->update(['featured' => true]);
        }

        if (! Publication::query()->where('featured', true)->exists()) {
            Publication::query()
                ->where('type', PublicationType::InternationalJournal->value)
                ->orderByDesc('year')
                ->limit(3)
                ->update(['featured' => true]);
        }
    }
}
