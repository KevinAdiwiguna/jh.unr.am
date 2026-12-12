<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentType;
use App\Enums\ContentStatus;
use App\Models\Appointment;

class AppointmentController extends ResourceController
{
    protected function modelClass(): string
    {
        return Appointment::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.appointments';
    }

    protected function singular(): string
    {
        return 'appointment';
    }

    protected function columns(): array
    {
        return ['position', 'organization', 'period_label', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'position', 'label' => 'Position', 'type' => 'text', 'required' => true],
            ['name' => 'organization', 'label' => 'Organisation', 'type' => 'text', 'required' => true],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => AppointmentType::options(), 'required' => true],
            ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['name' => 'period_label', 'label' => 'Period (as displayed)', 'type' => 'text'],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date'],
            ['name' => 'is_current', 'label' => 'Current position', 'type' => 'checkbox'],
            ['name' => 'description', 'label' => 'Responsibilities', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
