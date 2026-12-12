<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryItemController extends ResourceController
{
    protected function modelClass(): string
    {
        return GalleryItem::class;
    }

    protected function viewPrefix(): string
    {
        return 'admin.gallery-items';
    }

    protected function singular(): string
    {
        return 'photograph';
    }

    protected function columns(): array
    {
        return ['caption', 'album_title', 'sort_order', 'status'];
    }

    /**
     * @return Builder<Model>
     */
    protected function indexQuery(): Builder
    {
        return GalleryItem::query()->with('album')->orderBy('sort_order')->orderByDesc('id');
    }

    public function index(Request $request): View
    {
        $query = $this->indexQuery();

        if ($album = $request->integer('album')) {
            $query->where('gallery_album_id', $album);
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('caption', 'like', '%'.$search.'%')
                    ->orWhere('alt', 'like', '%'.$search.'%');
            });
        }

        return view('admin.resource.index', [
            'records' => $query->paginate(24)->withQueryString(),
            'fields' => $this->fields(),
            'columns' => $this->columns(),
            'singular' => $this->singular(),
            'prefix' => $this->viewPrefix(),
        ]);
    }

    protected function fields(): array
    {
        return [
            ['name' => 'gallery_album_id', 'label' => 'Album', 'type' => 'select', 'options' => $this->albumOptions(), 'required' => true],
            ['name' => 'image_path', 'label' => 'Photograph', 'type' => 'image', 'directory' => 'gallery', 'required' => true, 'hint' => 'JPG, PNG, or WebP up to 8 MB.'],
            ['name' => 'alt', 'label' => 'Alternative text', 'type' => 'text', 'required' => true, 'hint' => 'Describe the photograph for screen readers.'],
            ['name' => 'caption', 'label' => 'Caption', 'type' => 'textarea'],
            ['name' => 'credit', 'label' => 'Photo credit', 'type' => 'text'],
            ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ContentStatus::options(), 'required' => true],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function albumOptions(): array
    {
        return GalleryAlbum::query()
            ->orderBy('title')
            ->get()
            ->mapWithKeys(fn (GalleryAlbum $album) => [(string) $album->getKey() => $album->title])
            ->all();
    }
}
