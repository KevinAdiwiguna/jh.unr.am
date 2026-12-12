<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\Project;

class ProjectController extends ResourceController
{
    protected function modelClass(): string
    {
        return Project::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.projects';
    }

    protected function singular(): string
    {
        return 'project';
    }

    protected function columns(): array
    {
        return ['title', 'period_label', 'project_status', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Project title', 'type' => 'text', 'required' => true],
            ['name' => 'role', 'label' => 'Role', 'type' => 'text'],
            ['name' => 'funder', 'label' => 'Funding institution', 'type' => 'text'],
            ['name' => 'collaborators', 'label' => 'Collaborating organisations', 'type' => 'textarea'],
            ['name' => 'period_label', 'label' => 'Period (as displayed)', 'type' => 'text'],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date'],
            ['name' => 'project_status', 'label' => 'Project status', 'type' => 'select', 'options' => ['ongoing' => 'Ongoing', 'completed' => 'Completed'], 'required' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'objectives', 'label' => 'Objectives', 'type' => 'textarea'],
            ['name' => 'outcomes', 'label' => 'Outcomes', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
