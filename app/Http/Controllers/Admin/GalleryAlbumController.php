<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\GalleryAlbum;

class GalleryAlbumController extends ResourceController
{
    protected function modelClass(): string
    {
        return GalleryAlbum::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.gallery-albums';
    }

    protected function singular(): string
    {
        return 'album';
    }

    protected function columns(): array
    {
        return ['title', 'period_label', 'event_date', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Album title', 'type' => 'text', 'required' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'cover_path', 'label' => 'Cover image', 'type' => 'image', 'directory' => 'gallery/covers', 'hint' => 'Optional. When empty, the first published photograph is used.'],
            ['name' => 'period_label', 'label' => 'Period label', 'type' => 'text', 'hint' => 'For example “Spring 2025” or “2019 – 2024”.'],
            ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
            ['name' => 'event_date', 'label' => 'Event date', 'type' => 'date'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
