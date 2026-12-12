<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\ResearchArea;

class ResearchAreaController extends ResourceController
{
    protected function modelClass(): string
    {
        return ResearchArea::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.research-areas';
    }

    protected function singular(): string
    {
        return 'research area';
    }

    protected function columns(): array
    {
        return ['title', 'sort_order', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'keywords', 'label' => 'Keywords', 'type' => 'list', 'hint' => 'Comma separated.'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
