<x-layouts.admin title="Dashboard">
    @php
        $publishedPercent = $totalRecords > 0
            ? (int) round($totalPublished / $totalRecords * 100)
            : 0;

        $metrics = [
            ['label' => 'Publications', 'value' => $counts['Publications'], 'note' => $published['Publications'].' published', 'route' => 'admin.publications.index'],
            ['label' => 'Projects', 'value' => $counts['Projects'], 'note' => $published['Projects'].' published', 'route' => 'admin.projects.index'],
            ['label' => 'Photographs', 'value' => $counts['Photographs'], 'note' => $counts['Gallery albums'].' albums', 'route' => 'admin.gallery-items.index'],
            ['label' => 'Unread messages', 'value' => $unreadMessages, 'note' => 'From the contact form', 'route' => 'admin.messages.index'],
        ];

        $attention = [
            ['Draft or archived publications', $unpublished, 'admin.publications.index'],
            ['Publications pending verification', $pendingVerification, 'admin.publications.index'],
            ['Unread contact messages', $unreadMessages, 'admin.messages.index'],
        ];
    @endphp

    <section class="admin-hero">
        <div class="admin-hero__main">
            <p class="admin-hero__eyebrow">Overview / {{ now()->format('F j, Y') }}</p>
            <h2 class="admin-hero__title">The public record, at a glance.</h2>
            <p class="admin-hero__lede">
                {{ number_format($totalPublished) }} of {{ number_format($totalRecords) }} records are published.
                Drafts and pending records stay hidden until their content has been verified.
            </p>

            <div class="mt-6 flex flex-wrap gap-2.5">
                <a href="{{ route('admin.publications.create') }}" class="btn btn-primary !min-h-10 !px-4 !text-[0.82rem]">
                    New publication
                </a>
                <a href="{{ route('admin.gallery-items.create') }}" class="btn btn-ghost !min-h-10 !px-4 !text-[0.82rem]">
                    Add photograph
                </a>
            </div>
        </div>

        <div class="admin-hero__aside">
            <p class="admin-hero__eyebrow">Publication coverage</p>
            <p class="admin-hero__percent">
                <span data-count="{{ $publishedPercent }}" data-count-duration="1">{{ $publishedPercent }}</span><span class="admin-hero__percent-unit">%</span>
            </p>

            <div class="admin-progress" role="img" aria-label="{{ $publishedPercent }} percent of records are published">
                <span style="width: {{ $publishedPercent }}%"></span>
            </div>

            <dl class="admin-hero__legend">
                <div>
                    <dt>Published</dt>
                    <dd>{{ number_format($totalPublished) }}</dd>
                </div>
                <div>
                    <dt>In review</dt>
                    <dd>{{ number_format($totalRecords - $totalPublished) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Key metrics">
        @foreach ($metrics as $metric)
            <a href="{{ route($metric['route']) }}" class="admin-metric">
                <p class="admin-metric__label">{{ $metric['label'] }}</p>
                <p class="admin-metric__value">
                    <span data-count="{{ $metric['value'] }}" data-count-duration="0.9">{{ number_format($metric['value']) }}</span>
                </p>
                <p class="admin-metric__note">{{ $metric['note'] }}</p>
            </a>
        @endforeach
    </section>

    <div class="mt-4 grid gap-4 xl:grid-cols-[1.35fr_1fr]">
        <section class="admin-card" aria-labelledby="attention-heading">
            <div class="admin-card__head">
                <div>
                    <p class="admin-card__eyebrow">Editorial queue</p>
                    <h2 id="attention-heading" class="admin-card__title">Needs attention</h2>
                </div>
                <a href="{{ route('admin.publications.index') }}" class="admin-card__link">Open publications</a>
            </div>

            <ul class="admin-attention">
                @foreach ($attention as [$label, $count, $route])
                    <li>
                        <a href="{{ route($route) }}" class="admin-attention__row">
                            <span class="admin-attention__label">{{ $label }}</span>
                            <span class="flex items-center gap-3">
                                <span @class(['admin-attention__count', 'is-clear' => $count === 0])>{{ number_format($count) }}</span>
                                <svg class="size-3.5 text-slate" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="admin-note">
                <p>
                    <span class="admin-note__dot" aria-hidden="true"></span>
                    Only records with the <span class="badge badge--published">Published</span> status appear on the public site.
                    Reviews are manual by design — nothing is inferred or auto-approved.
                </p>
            </div>
        </section>

        <section class="admin-card" aria-labelledby="record-heading">
            <div class="admin-card__head">
                <div>
                    <p class="admin-card__eyebrow">Academic record</p>
                    <h2 id="record-heading" class="admin-card__title">Profile and history</h2>
                </div>
                <a href="{{ route('admin.profile.edit') }}" class="admin-card__link">Edit</a>
            </div>

            <dl class="admin-record">
                <div>
                    <dt>Profile</dt>
                    <dd>
                        @if ($profile->exists)
                            <x-site.status-badge :status="$profile->status" />
                        @else
                            <span class="badge badge--draft">Not created</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt>Degrees</dt>
                    <dd><span class="admin-record__value">{{ $counts['Degrees'] }}</span> <span class="text-xs text-slate">published {{ $published['Degrees'] }}</span></dd>
                </div>
                <div>
                    <dt>Appointments</dt>
                    <dd><span class="admin-record__value">{{ $counts['Appointments'] }}</span> <span class="text-xs text-slate">published {{ $published['Appointments'] }}</span></dd>
                </div>
                <div>
                    <dt>Research areas</dt>
                    <dd><span class="admin-record__value">{{ $counts['Research areas'] }}</span> <span class="text-xs text-slate">published {{ $published['Research areas'] }}</span></dd>
                </div>
            </dl>

            <div class="admin-card__foot">
                <a href="{{ route('admin.degrees.index') }}" class="admin-card__link">Degrees</a>
                <span class="text-rule" aria-hidden="true">/</span>
                <a href="{{ route('admin.appointments.index') }}" class="admin-card__link">Appointments</a>
                <span class="text-rule" aria-hidden="true">/</span>
                <a href="{{ route('admin.settings.edit') }}" class="admin-card__link">Settings</a>
            </div>
        </section>
    </div>

    <div class="mt-4 grid gap-4 xl:grid-cols-[1.35fr_1fr]">
        <section class="admin-card overflow-hidden" aria-labelledby="recent-publications-heading">
            <div class="admin-card__head">
                <div>
                    <p class="admin-card__eyebrow">Recently edited</p>
                    <h2 id="recent-publications-heading" class="admin-card__title">Publications</h2>
                </div>
                <a href="{{ route('admin.publications.index') }}" class="admin-card__link">All publications</a>
            </div>

            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPublications as $publication)
                            <tr>
                                <td class="max-w-md">{{ \Illuminate\Support\Str::limit($publication->title, 84) }}</td>
                                <td class="font-mono">{{ $publication->year }}</td>
                                <td><x-site.status-badge :status="$publication->status" /></td>
                                <td class="whitespace-nowrap text-xs text-slate">{{ $publication->updated_at?->diffForHumans() }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.publications.edit', $publication) }}" class="admin-card__link">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-slate">No publications yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-card" aria-labelledby="messages-heading">
            <div class="admin-card__head">
                <div>
                    <p class="admin-card__eyebrow">Inbox</p>
                    <h2 id="messages-heading" class="admin-card__title">Recent messages</h2>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="admin-card__link">All</a>
            </div>

            @if ($recentMessages->isEmpty())
                <p class="px-5 py-10 text-center text-sm text-slate">No messages have been received yet.</p>
            @else
                <ul class="admin-inbox">
                    @foreach ($recentMessages as $message)
                        <li>
                            <a href="{{ route('admin.messages.show', $message) }}" class="admin-inbox__row">
                                <span class="admin-inbox__avatar" aria-hidden="true">{{ mb_substr($message->name, 0, 1) }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-3">
                                        <span class="truncate text-sm font-medium">{{ $message->name }}</span>
                                        <span class="shrink-0 font-mono text-[0.62rem] uppercase tracking-[0.08em] text-slate">
                                            {{ $message->created_at?->format('j M') }}
                                        </span>
                                    </span>
                                    <span class="mt-0.5 block truncate text-xs text-slate">{{ $message->subject }}</span>
                                </span>
                                <span @class(['admin-inbox__dot', 'is-new' => $message->status === \App\Enums\MessageStatus::New]) aria-hidden="true"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="admin-card mt-4" aria-labelledby="gallery-heading">
        <div class="admin-card__head">
            <div>
                <p class="admin-card__eyebrow">Gallery</p>
                <h2 id="gallery-heading" class="admin-card__title">Recently added photographs</h2>
            </div>
            <a href="{{ route('admin.gallery-items.index') }}" class="admin-card__link">Manage gallery</a>
        </div>

        @if ($recentPhotographs->isEmpty())
            <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-8">
                <p class="max-w-lg text-sm leading-relaxed text-slate">
                    No photographs have been uploaded yet. Albums stay hidden from the public site until at least
                    one published photograph carries verified captions and credits.
                </p>
                <a href="{{ route('admin.gallery-items.create') }}" class="btn btn-ghost !min-h-10 !px-4 !text-[0.82rem]">
                    Upload a photograph
                </a>
            </div>
        @else
            <div class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recentPhotographs as $photograph)
                    <a href="{{ route('admin.gallery-items.edit', $photograph) }}" class="group block">
                        <span class="admin-thumb">
                            <img src="{{ $photograph->imageUrl() }}" alt="{{ $photograph->altText() }}" loading="lazy" decoding="async">
                        </span>
                        <span class="mt-2 flex items-center justify-between gap-2">
                            <span class="truncate text-xs text-slate">{{ $photograph->album?->title ?? 'No album' }}</span>
                            <x-site.status-badge :status="$photograph->status" class="shrink-0" />
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.admin>
