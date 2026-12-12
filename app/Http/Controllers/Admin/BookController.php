<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookType;
use App\Enums\ContentStatus;
use App\Models\Book;

class BookController extends ResourceController
{
    protected function modelClass(): string
    {
        return Book::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.books';
    }

    protected function singular(): string
    {
        return 'book';
    }

    protected function columns(): array
    {
        return ['title', 'publisher', 'year', 'status'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
            ['name' => 'authors', 'label' => 'Authors', 'type' => 'text'],
            ['name' => 'book_type', 'label' => 'Type', 'type' => 'select', 'options' => BookType::options(), 'required' => true],
            ['name' => 'publisher', 'label' => 'Publisher', 'type' => 'text'],
            ['name' => 'year', 'label' => 'Year', 'type' => 'number'],
            ['name' => 'isbn', 'label' => 'ISBN', 'type' => 'text', 'hint' => 'Only enter a verified ISBN.'],
            ['name' => 'url', 'label' => 'Official URL', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'cover_path', 'label' => 'Cover image', 'type' => 'image', 'directory' => 'covers', 'hint' => 'JPG, PNG, or WebP up to 8 MB.'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }
}
