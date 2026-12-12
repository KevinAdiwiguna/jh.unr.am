<?php

use App\Enums\ContentStatus;
use App\Models\Appointment;
use App\Models\Award;
use App\Models\Book;
use App\Models\Course;
use App\Models\Degree;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Models\Supervision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();

    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('renders every admin index and create screen', function (string $resource) {
    $this->get(route('admin.'.$resource.'.index'))->assertOk();
    $this->get(route('admin.'.$resource.'.create'))->assertOk();
})->with([
    'publications',
    'projects',
    'research-areas',
    'courses',
    'supervisions',
    'books',
    'awards',
    'activities',
    'gallery-albums',
    'gallery-items',
    'degrees',
    'appointments',
]);

it('renders the admin edit screens for existing records', function () {
    $this->get(route('admin.publications.edit', Publication::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.projects.edit', Project::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.research-areas.edit', ResearchArea::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.books.edit', Book::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.awards.edit', Award::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.degrees.edit', Degree::query()->firstOrFail()))->assertOk();
    $this->get(route('admin.appointments.edit', Appointment::query()->firstOrFail()))->assertOk();

    $album = GalleryAlbum::query()->create(['title' => 'Gallery edit screen', 'status' => 'draft']);
    $item = GalleryItem::query()->create([
        'gallery_album_id' => $album->id,
        'image_path' => 'gallery/example.jpg',
        'alt' => 'Example photograph',
        'status' => 'draft',
    ]);

    $this->get(route('admin.gallery-albums.edit', $album))->assertOk();
    $this->get(route('admin.gallery-items.edit', $item))->assertOk();
});

it('renders the operational admin screens', function () {
    $this->get(route('admin.dashboard'))->assertOk();
    $this->get(route('admin.profile.edit'))->assertOk();
    $this->get(route('admin.settings.edit'))->assertOk();
    $this->get(route('admin.messages.index'))->assertOk();
    $this->get(route('admin.media.index'))->assertOk();
});

it('creates and deletes a publication through the admin panel', function () {
    $this->post(route('admin.publications.store'), [
        'title' => 'A new working paper on spectrum sharing',
        'type' => 'research_report',
        'year' => 2026,
        'status' => 'draft',
    ])->assertRedirect();

    $publication = Publication::query()->where('title', 'A new working paper on spectrum sharing')->firstOrFail();

    expect($publication->slug)->toBe('a-new-working-paper-on-spectrum-sharing');

    $this->delete(route('admin.publications.destroy', $publication))->assertRedirect();

    expect(Publication::query()->find($publication->id))->toBeNull();
});

it('keeps courses unpublished because none are verified', function () {
    expect(Course::query()->count())->toBe(0)
        ->and(Supervision::query()->count())->toBe(3);
});

it('creates a gallery album and uploads a photograph', function () {
    Storage::fake('public');

    $jpeg = base64_decode(
        '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
        .'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
        .'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
    );

    $this->post(route('admin.gallery-albums.store'), [
        'title' => 'Graduate research workshop',
        'description' => 'Photographs from a two-day workshop.',
        'period_label' => 'Spring 2026',
        'location' => 'Seoul',
        'status' => 'published',
    ])->assertRedirect();

    $album = GalleryAlbum::query()->where('title', 'Graduate research workshop')->firstOrFail();

    expect($album->slug)->toBe('graduate-research-workshop');

    $this->post(route('admin.gallery-items.store'), [
        'gallery_album_id' => (string) $album->getKey(),
        'image_path' => UploadedFile::fake()->createWithContent('workshop.jpg', $jpeg),
        'alt' => 'Participants reviewing research posters',
        'caption' => 'Poster session on the second day.',
        'credit' => 'Photo: TEMEP',
        'sort_order' => 1,
        'status' => 'published',
    ])->assertRedirect();

    $item = GalleryItem::query()->firstOrFail();

    expect($item->gallery_album_id)->toBe($album->id)
        ->and($item->image_path)->toStartWith('gallery/')
        ->and($item->status)->toBe(ContentStatus::Published);

    Storage::disk('public')->assertExists($item->image_path);
});

it('uploads a portrait and CV for the profile', function () {
    Storage::fake('public');

    $jpeg = base64_decode(
        '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
        .'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
        .'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
    );

    $this->put(route('admin.profile.update'), [
        'name' => 'Dr. JunSeok Ioseph Hwang',
        'status' => 'published',
        'photo' => UploadedFile::fake()->createWithContent('portrait.jpg', $jpeg),
        'cv' => UploadedFile::fake()->create('cv.pdf', 400, 'application/pdf'),
    ])->assertRedirect();

    $profile = Profile::current();

    expect($profile->photo_path)->toStartWith('media/')
        ->and($profile->cv_path)->toStartWith('documents/');

    Storage::disk('public')->assertExists($profile->photo_path);
    Storage::disk('public')->assertExists($profile->cv_path);
});
