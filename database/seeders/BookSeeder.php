<?php

namespace Database\Seeders;

use App\Enums\BookType;
use App\Enums\ContentStatus;
use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('data/books.php');

        foreach ($rows as $index => $row) {
            Book::query()->updateOrCreate(
                ['title' => $row['title'], 'year' => $row['year'] ?? null],
                [
                    'authors' => $row['authors'] ?? null,
                    'publisher' => $row['publisher'] ?? null,
                    'isbn' => $row['isbn'] ?? null,
                    'book_type' => BookType::Book,
                    'sort_order' => $index,
                    'status' => ContentStatus::Published,
                    'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                    'verified_at' => now(),
                    'published_at' => now(),
                ],
            );
        }
    }
}
