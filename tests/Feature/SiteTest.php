<?php

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\ContactMessage;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

it('renders the homepage with published academic content', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('JunSeok')
        ->assertSee('Technology Management')
        ->assertSee('Publication explorer')
        ->assertSee('Research interests');
});

it('resolves research areas by slug and links related publications', function () {
    $area = ResearchArea::query()->published()->firstOrFail();

    $this->get(route('research.show', $area))
        ->assertOk()
        ->assertSee($area->title);
});

it('filters the publication explorer by type', function () {
    $this->get(route('publications.index', ['type' => PublicationType::InternationalJournal->value]))
        ->assertOk()
        ->assertSee(PublicationType::InternationalJournal->label());

    $domestic = Publication::query()
        ->published()
        ->where('type', PublicationType::DomesticJournal->value)
        ->firstOrFail();

    $this->get(route('publications.index', ['type' => PublicationType::DomesticJournal->value]))
        ->assertOk()
        ->assertSee($domestic->title);
});

it('hides records that are not published', function () {
    $draft = Publication::query()->create([
        'title' => 'A draft record that must stay private',
        'type' => PublicationType::InternationalJournal,
        'year' => 2026,
        'status' => ContentStatus::Draft,
    ]);

    $this->get(route('publications.index', ['search' => 'draft record']))
        ->assertOk()
        ->assertDontSee($draft->title);

    $this->get(route('publications.show', $draft))->assertNotFound();
});

it('shows a verified publication record with citation tools', function () {
    $publication = Publication::query()->published()->firstOrFail();

    $this->get(route('publications.show', $publication))
        ->assertOk()
        ->assertSee($publication->title)
        ->assertSee('Copy APA')
        ->assertSee('Copy BibTeX')
        ->assertSee('Abstract');
});

it('stores a contact message and rejects invalid input', function () {
    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.org',
        'organization' => 'Analytical Engines',
        'subject' => 'Research collaboration',
        'message' => 'I would like to discuss a joint study on innovation measurement.',
    ])->assertRedirect();

    expect(ContactMessage::query()->count())->toBe(1)
        ->and(ContactMessage::query()->first()->email)->toBe('ada@example.org');

    $this->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'subject' => '',
        'message' => 'short',
    ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

it('restricts the admin panel to administrators', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $user = User::factory()->create(['is_admin' => false]);
    $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
});

it('renders the standard login page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Sign in')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false);

    $this->get('/admin/login')->assertRedirect(route('login'));
});

it('signs an administrator in and out', function () {
    $admin = User::factory()->create([
        'email' => 'editor@example.org',
        'password' => 'secret-password',
        'is_admin' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'secret-password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);

    $this->post(route('logout'))->assertRedirect(route('home'));

    $this->assertGuest();
});

it('rejects invalid credentials and non-administrator accounts', function () {
    $this->post(route('login.store'), [
        'email' => 'nobody@example.org',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $user = User::factory()->create([
        'email' => 'reader@example.org',
        'password' => 'secret-password',
        'is_admin' => false,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secret-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('lets an administrator publish a draft publication', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $publication = Publication::query()->create([
        'title' => 'Unpublished working paper',
        'type' => PublicationType::ResearchReport,
        'year' => 2026,
        'status' => ContentStatus::Draft,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.publications.update', $publication), [
            'title' => 'Unpublished working paper',
            'type' => PublicationType::ResearchReport->value,
            'year' => 2026,
            'status' => ContentStatus::Published->value,
        ])
        ->assertRedirect();

    expect($publication->fresh()->status)->toBe(ContentStatus::Published)
        ->and($publication->fresh()->published_at)->not->toBeNull();
});

it('publishes a sitemap containing detail pages', function () {
    $publication = Publication::query()->published()->firstOrFail();
    $project = Project::query()->published()->firstOrFail();

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('publications.show', $publication), false)
        ->assertSee(route('projects.show', $project), false);
});

it('shows only published gallery albums and photographs', function () {
    Storage::fake('public');

    $album = GalleryAlbum::query()->create([
        'title' => 'Research visit to Bandung',
        'description' => 'Photographs from a joint smart city research visit.',
        'event_date' => '2025-04-10',
        'status' => ContentStatus::Published,
    ]);

    $item = GalleryItem::query()->create([
        'gallery_album_id' => $album->id,
        'image_path' => 'gallery/bandung-session.jpg',
        'alt' => 'Researchers discussing a smart city dashboard',
        'caption' => 'Working session with the city planning team.',
        'status' => ContentStatus::Published,
    ]);

    $draft = GalleryAlbum::query()->create([
        'title' => 'Unpublished album that must stay private',
        'status' => ContentStatus::Draft,
    ]);

    GalleryItem::query()->create([
        'gallery_album_id' => $draft->id,
        'image_path' => 'gallery/private.jpg',
        'alt' => 'Private photograph',
        'status' => ContentStatus::Published,
    ]);

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee($album->title)
        ->assertSee('1 photograph')
        ->assertDontSee($draft->title);

    $this->get(route('gallery.show', $album))
        ->assertOk()
        ->assertSee($item->caption)
        ->assertSee('gallery/bandung-session.jpg');

    $this->get(route('gallery.show', $draft))->assertNotFound();
});
