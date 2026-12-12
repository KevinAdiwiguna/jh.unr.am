<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\GalleryAlbum;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('about'), 'priority' => '0.8'],
            ['loc' => route('research.index'), 'priority' => '0.8'],
            ['loc' => route('publications.index'), 'priority' => '0.9'],
            ['loc' => route('projects.index'), 'priority' => '0.8'],
            ['loc' => route('gallery.index'), 'priority' => '0.6'],
            ['loc' => route('teaching.index'), 'priority' => '0.7'],
            ['loc' => route('supervision'), 'priority' => '0.6'],
            ['loc' => route('contact.index'), 'priority' => '0.6'],
        ]);

        ResearchArea::query()->published()->get()->each(
            fn (ResearchArea $area) => $urls->push(['loc' => route('research.show', $area), 'priority' => '0.6'])
        );

        Publication::query()->published()->get()->each(
            fn (Publication $publication) => $urls->push(['loc' => route('publications.show', $publication), 'priority' => '0.5'])
        );

        Project::query()->published()->get()->each(
            fn (Project $project) => $urls->push(['loc' => route('projects.show', $project), 'priority' => '0.5'])
        );

        Book::query()->published()->get()->each(
            fn (Book $book) => $urls->push(['loc' => route('about').'#books', 'priority' => '0.4'])
        );

        GalleryAlbum::query()->published()->get()->each(
            fn (GalleryAlbum $album) => $urls->push(['loc' => route('gallery.show', $album), 'priority' => '0.5'])
        );

        return response()
            ->view('sitemap', ['urls' => $urls, 'updatedAt' => now()])
            ->header('Content-Type', 'application/xml');
    }
}
