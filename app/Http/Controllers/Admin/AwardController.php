<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\Award;

class AwardController extends ResourceController
{
    protected function modelClass(): string
    {
        return Award::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.awards';
    }

    protected function singular(): string
    {
        return 'award';
    }

    protected function columns(): array
    {
        return ['title', 'organization', 'year', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Award title', 'type' => 'text', 'required' => true],
            ['name' => 'organization', 'label' => 'Awarding organisation', 'type' => 'text'],
            ['name' => 'year', 'label' => 'Year', 'type' => 'number'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
