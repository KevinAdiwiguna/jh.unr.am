<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AcademicLevel;
use App\Enums\ContentStatus;
use App\Models\Course;

class CourseController extends ResourceController
{
    protected function modelClass(): string
    {
        return Course::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.courses';
    }

    protected function singular(): string
    {
        return 'course';
    }

    protected function columns(): array
    {
        return ['code', 'title', 'level', 'semester', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'code', 'label' => 'Course code', 'type' => 'text'],
            ['name' => 'title', 'label' => 'Course title', 'type' => 'text', 'required' => true],
            ['name' => 'level', 'label' => 'Academic level', 'type' => 'select', 'options' => AcademicLevel::options(), 'required' => true],
            ['name' => 'semester', 'label' => 'Semester', 'type' => 'text'],
            ['name' => 'language', 'label' => 'Language of instruction', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'objectives', 'label' => 'Learning objectives', 'type' => 'list', 'hint' => 'Comma separated.'],
            ['name' => 'syllabus_path', 'label' => 'Syllabus document', 'type' => 'file', 'directory' => 'courses'],
            ['name' => 'materials_path', 'label' => 'Course materials', 'type' => 'file', 'directory' => 'courses'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
