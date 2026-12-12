<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PublicationController extends ResourceController
{
    protected function modelClass(): string
    {
        return Publication::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.publications';
    }

    protected function singular(): string
    {
        return 'publication';
    }

    protected function columns(): array
    {
        return ['title', 'year', 'type', 'status'];
    }

    /**
     * @return Builder<Model>
     */
    protected function indexQuery(): Builder
    {
        return Publication::query()->orderByDesc('year')->orderBy('title');
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'rules' => ['required', 'string', 'max:2048']],
            ['name' => 'authors', 'label' => 'Authors', 'type' => 'text', 'hint' => 'Exactly as printed on the publication.'],
            ['name' => 'type', 'label' => 'Publication type', 'type' => 'select', 'options' => PublicationType::options(), 'required' => true],
            ['name' => 'year', 'label' => 'Year', 'type' => 'number', 'required' => true, 'rules' => ['required', 'integer', 'min:1980', 'max:2100']],
            ['name' => 'venue', 'label' => 'Journal or conference', 'type' => 'text'],
            ['name' => 'volume', 'label' => 'Volume', 'type' => 'text'],
            ['name' => 'issue', 'label' => 'Issue', 'type' => 'text'],
            ['name' => 'pages', 'label' => 'Pages', 'type' => 'text'],
            ['name' => 'publisher', 'label' => 'Publisher', 'type' => 'text'],
            ['name' => 'doi', 'label' => 'DOI', 'type' => 'text', 'hint' => 'Only enter a DOI that has been verified.'],
            ['name' => 'url', 'label' => 'Official URL', 'type' => 'text'],
            ['name' => 'research_area_id', 'label' => 'Research area', 'type' => 'select', 'options' => $this->researchAreaOptions()],
            ['name' => 'abstract', 'label' => 'Abstract', 'type' => 'textarea', 'hint' => 'Leave empty if no verified abstract is available.'],
            ['name' => 'keywords', 'label' => 'Keywords', 'type' => 'list', 'hint' => 'Comma separated.'],
            ['name' => 'featured', 'label' => 'Featured on homepage', 'type' => 'checkbox'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function researchAreaOptions(): array
    {
        return ResearchArea::query()
            ->orderBy('title')
            ->pluck('title', 'id')
            ->all();
    }
}
