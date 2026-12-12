<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Models\Activity;

class ActivityController extends ResourceController
{
    protected function modelClass(): string
    {
        return Activity::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.activities';
    }

    protected function singular(): string
    {
        return 'activity';
    }

    protected function columns(): array
    {
        return ['title', 'type', 'activity_date', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => ActivityType::options(), 'required' => true],
            ['name' => 'venue', 'label' => 'Venue', 'type' => 'text'],
            ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['name' => 'activity_date', 'label' => 'Date', 'type' => 'date'],
            ['name' => 'period_label', 'label' => 'Period label', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
