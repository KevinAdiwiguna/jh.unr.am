<?php

namespace App\Http\Controllers\Site;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::query()
            ->published()
            ->with('publishedItems')
            ->withCount(['publishedItems as photographs_count'])
            ->orderBy('sort_order')
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get();

        $latest = GalleryItem::query()
            ->published()
            ->whereHas('album', fn ($query) => $query->published())
            ->with('album')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('site.gallery.index', [
            'albums' => $albums,
            'latest' => $latest,
            'photoCount' => $albums->sum('photographs_count'),
        ]);
    }

    public function show(GalleryAlbum $album): View
    {
        abort_unless($album->status === ContentStatus::Published, 404);

        $items = $album->publishedItems()->get();

        $moreAlbums = GalleryAlbum::query()
            ->published()
            ->whereKeyNot($album->getKey())
            ->withCount(['publishedItems as photographs_count'])
            ->orderByDesc('event_date')
            ->limit(3)
            ->get();

        return view('site.gallery.show', [
            'album' => $album,
            'items' => $items,
            'moreAlbums' => $moreAlbums,
        ]);
    }
}
