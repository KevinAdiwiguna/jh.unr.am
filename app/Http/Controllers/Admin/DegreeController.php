<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\Degree;

class DegreeController extends ResourceController
{
    protected function modelClass(): string
    {
        return Degree::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.degrees';
    }

    protected function singular(): string
    {
        return 'degree';
    }

    protected function columns(): array
    {
        return ['degree', 'institution', 'end_year', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'degree', 'label' => 'Degree', 'type' => 'text', 'required' => true],
            ['name' => 'field', 'label' => 'Field of study', 'type' => 'text'],
            ['name' => 'institution', 'label' => 'Institution', 'type' => 'text', 'required' => true],
            ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['name' => 'start_year', 'label' => 'Start year', 'type' => 'number'],
            ['name' => 'end_year', 'label' => 'Graduation year', 'type' => 'number'],
            ['name' => 'thesis_title', 'label' => 'Thesis or dissertation', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
