<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AcademicLevel;
use App\Enums\ContentStatus;
use App\Enums\SupervisionAvailability;
use App\Models\Supervision;

class SupervisionController extends ResourceController
{
    protected function modelClass(): string
    {
        return Supervision::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.supervisions';
    }

    protected function singular(): string
    {
        return 'supervision level';
    }

    protected function columns(): array
    {
        return ['level', 'availability', 'capacity', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'level', 'label' => 'Academic level', 'type' => 'select', 'options' => AcademicLevel::options(), 'required' => true],
            ['name' => 'availability', 'label' => 'Availability', 'type' => 'select', 'options' => SupervisionAvailability::options(), 'required' => true],
            ['name' => 'capacity', 'label' => 'Total capacity', 'type' => 'number', 'hint' => 'Leave empty until the capacity is confirmed.'],
            ['name' => 'current_count', 'label' => 'Currently supervised', 'type' => 'number', 'hint' => 'Leave empty until the figure is confirmed.'],
            ['name' => 'topics', 'label' => 'Research topics', 'type' => 'list', 'hint' => 'Comma separated.'],
            ['name' => 'eligibility', 'label' => 'Eligibility', 'type' => 'textarea'],
            ['name' => 'application_instructions', 'label' => 'Application instructions', 'type' => 'textarea'],
            ['name' => 'application_period', 'label' => 'Application period', 'type' => 'text'],
            ['name' => 'contact_email', 'label' => 'Contact email', 'type' => 'email'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
