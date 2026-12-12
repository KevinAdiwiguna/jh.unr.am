<x-layouts.public>

    {{-- 02 · Hero --}}
    <section class="shell pt-28 md:pt-32" id="top" data-section data-hero>
        <div class="grid grid-cols-12 gap-4 md:gap-5">

            {{-- Identity --}}
            <div class="col-span-12 order-2 lg:order-1 lg:col-span-7 flex flex-col justify-between rounded-[var(--radius-cell)] border border-rule bg-cell p-6 md:p-9" data-hero-cell>
                <div>
                    <p class="label-mono">Seoul National University · College of Engineering</p>

                    <h1 class="display-name mt-5" data-hero-name>
                        <span class="hero-line" data-hero-line>JunSeok</span>
                        <span class="hero-line" data-hero-line>Ioseph Hwang</span>
                    </h1>

                    <p class="mt-5 max-w-md text-[0.95rem] leading-relaxed text-slate" data-hero-meta>
                        Adjunct Professor at University of Mataram
                    </p>
                </div>

                <div class="mt-10">
                    <p class="max-w-xl text-[0.98rem] leading-relaxed text-ink-soft" data-hero-meta>
                        Tenured full professor in the Technology Management, Economics, and Policy Program,
                        and head of the Integrated Major in Smart City Global Convergence.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3" data-hero-meta>
                        <a href="{{ $profile->cvUrl() }}" class="btn btn-primary" download>
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M8 2v8m0 0 3-3m-3 3L5 7M3 13h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Download CV
                        </a>
                        <a href="{{ route('contact.index') }}" class="btn btn-ghost">Contact</a>
                        <a href="{{ route('about') }}" class="link-inline ml-1 text-sm">Full biography</a>
                    </div>

                    <div class="mt-8 grid gap-5 border-t border-rule pt-5 sm:grid-cols-2" data-hero-meta>
                        <div>
                            <p class="label-mono">Research focus</p>
                            <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-ink-soft">
                                {{ $profile->research_summary ?? 'Technological innovation, emerging technology, and the economics of digital infrastructure.' }}
                            </p>
                        </div>

                        <div>
                            <p class="label-mono">Based in</p>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">
                                Seoul, Republic of Korea<br>
                                <span class="font-mono text-[0.7rem] uppercase tracking-[0.1em] text-slate">Office 37-320</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Portrait cell --}}
            <figure class="order-1 lg:order-2 col-span-12 lg:col-span-5 flex flex-col" data-hero-cell>
                <div class="relative aspect-[4/5] w-full overflow-hidden rounded-[var(--radius-cell)] bg-inverse text-on-inverse" data-hero-media>
                    @if ($profile->photo_path)
                        <div class="absolute inset-0" data-media-parallax>
                            @php
                                $photoPath = (string) $profile->photo_path;
                                $webpPath = preg_replace('/\.(jpe?g|png|webp)$/i', '.webp', $photoPath);
                                $hasWebp = $webpPath !== $photoPath
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($webpPath);
                            @endphp

                            <picture>
                                @if ($hasWebp)
                                    <source srcset="{{ asset('storage/'.$webpPath) }}" type="image/webp">
                                @endif
                                <img
                                    src="{{ asset('storage/'.$profile->photo_path) }}"
                                    alt="Portrait of {{ $profile->name }}"
                                    class="h-full w-full object-cover object-[center_16%]"
                                    width="720"
                                    height="818"
                                    fetchpriority="high"
                                    decoding="async"
                                >
                            </picture>
                        </div>
                    @else
                        <div class="absolute inset-0 flex flex-col justify-between p-7 md:p-8">
                            <div class="flex items-start justify-between">
                                <p class="label-mono !text-on-inverse-muted">Faculty portrait</p>
                                <p class="label-mono !text-on-inverse-muted">08826</p>
                            </div>

                            <p
                                class="select-none font-semibold leading-none tracking-[-0.06em]"
                                style="font-size: clamp(6rem, 13vw, 11rem); color: var(--color-on-inverse);"
                                aria-hidden="true"
                            >JH</p>

                            <div class="flex items-end justify-between gap-4">
                                <p class="max-w-[16rem] text-sm leading-relaxed text-on-inverse-muted">
                                    Technology management, innovation, and the economics of digital infrastructure.
                                </p>
                                <span class="shrink-0 whitespace-nowrap font-mono text-[0.65rem] tracking-[0.14em] text-on-inverse-muted">37-320</span>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($profile->photo_path)
                    <figcaption class="mt-2 px-1 font-mono text-[0.6rem] uppercase tracking-[0.12em] text-slate">
                        Photo: TEMEP, Seoul National University
                    </figcaption>
                @endif
            </figure>
            </div>
        </div>

        {{-- 03 · Academic snapshot --}}
        <div class="mt-4 grid grid-cols-2 gap-4 md:mt-5 md:grid-cols-4 md:gap-5">
            @foreach ([
                ['label' => 'Academic experience', 'value' => $stats['years'], 'suffix' => '+', 'unit' => 'years'],
                ['label' => 'Peer-reviewed publications', 'value' => $stats['publications'], 'suffix' => '', 'unit' => 'records'],
                ['label' => 'Research & development projects', 'value' => $stats['projects'], 'suffix' => '', 'unit' => 'projects'],
                ['label' => 'Institutional affiliations', 'value' => $stats['affiliations'], 'suffix' => '', 'unit' => 'organisations'],
            ] as $stat)
                <div class="bento bento--interactive p-5 md:p-6" data-hero-cell>
                    <p class="label-mono">{{ $stat['label'] }}</p>
                    <p class="mt-6 font-mono text-[1.9rem] leading-none tracking-tight md:text-[2.2rem]">
                        <span data-count="{{ $stat['value'] }}" data-count-delay="0.55">{{ number_format($stat['value']) }}</span>{{ $stat['suffix'] }}
                    </p>
                    <p class="mt-1.5 text-xs text-slate">{{ $stat['unit'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 04 · Research interests --}}
    <section class="shell mt-24 md:mt-32" id="research" data-section>
        <x-site.section-heading
            label="Research interests / {{ str_pad((string) $researchAreas->count(), 2, '0', STR_PAD_LEFT) }} areas"
            title="The questions that organise the work"
            :href="$researchAreas->isNotEmpty() ? route('research.index') : null"
            href-label="All research areas"
        />

        <div class="mt-9 grid grid-cols-12 gap-4 md:gap-5">
            @foreach ($researchAreas as $index => $area)
                <a
                    href="{{ route('research.show', $area) }}"
                    class="bento bento--interactive col-span-12 flex flex-col justify-between p-6 md:p-7 {{ match ($index) { 0 => 'md:col-span-5 min-h-[15rem]', 1 => 'md:col-span-4 min-h-[11rem]', 2 => 'md:col-span-3 min-h-[11rem]', default => 'md:col-span-4 min-h-[11rem]' } }}"
                    data-reveal
                >
                    <p class="label-mono">0{{ $index + 1 }}</p>
                    <div class="mt-8">
                        <h3 class="text-[1.15rem] leading-snug tracking-tight font-medium">{{ $area->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate">{{ $area->description }}</p>
                    </div>
                </a>
            @endforeach

            <div class="col-span-12 flex flex-col justify-between rounded-[var(--radius-cell)] border border-dashed border-rule-strong p-6 md:col-span-8 md:p-7" data-reveal>
                <p class="label-mono">Research record</p>
                <div class="mt-8 flex flex-wrap items-end justify-between gap-4">
                    <p class="max-w-md text-sm leading-relaxed text-slate">
                        Each area links to the publications and projects that belong to it, drawn from the full
                        academic record.
                    </p>
                    <a href="{{ route('research.index') }}" class="btn btn-ghost">Explore all areas</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 05 · Featured publications --}}
    <section class="shell mt-24 md:mt-32" id="publications" data-section>
        <x-site.section-heading
            label="Selected publications / {{ now()->year }}"
            title="Recent work"
            :count="$stats['publications'].' records in the collection'"
            :href="route('publications.index')"
            href-label="Browse all publications"
        />

        <div class="mt-6">
            @foreach ($featuredPublications as $publication)
                <x-site.publication-row :publication="$publication" />
            @endforeach
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-4">
            <a href="{{ route('publications.index') }}" class="btn btn-ghost">Publication explorer</a>
            <p class="meta-line">Filter by year, type, research area, and author</p>
        </div>
    </section>

    {{-- 06 · Academic journey --}}
    <section class="shell mt-24 md:mt-32" id="journey">
        <div class="grid grid-cols-12 gap-4 md:gap-5">
            <div class="col-span-12 lg:col-span-4">
                <p class="label-mono">Academic journey / 1985 – present</p>
                <h2 class="section-title mt-2">Education and appointments</h2>
                <p class="prose-editorial mt-4 text-sm">
                    Degrees from Yonsei University, the University of Colorado Boulder, and the University of
                    Pittsburgh, followed by appointments at Syracuse University and Seoul National University.
                </p>
                <a href="{{ route('about') }}" class="link-inline mt-4 inline-block text-sm">Full academic record</a>
            </div>

            <div class="col-span-12 lg:col-span-8">
                <div class="timeline mt-2">
                    @foreach ($degrees as $degree)
                        <div class="timeline-item" data-reveal>
                            <p class="meta-line">{{ $degree->periodLabel() }}</p>
                            <p class="mt-1 text-[1.02rem] font-medium tracking-tight">{{ $degree->degree }}, {{ $degree->field }}</p>
                            <p class="mt-0.5 text-sm text-slate">{{ $degree->institution }}</p>
                            @if ($degree->thesis_title)
                                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate italic">{{ $degree->thesis_title }}</p>
                            @endif
                        </div>
                    @endforeach

                    @foreach ($academicAppointments as $appointment)
                        <div class="timeline-item {{ $appointment->is_current ? 'timeline-item--current' : '' }}" data-reveal>
                            <p class="meta-line">{{ $appointment->period_label }}</p>
                            <p class="mt-1 text-[1.02rem] font-medium tracking-tight">{{ $appointment->position }}</p>
                            <p class="mt-0.5 text-sm text-slate">{{ $appointment->organization }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 07 · Projects --}}
    <section class="shell mt-24 md:mt-32" id="projects" data-section>
        <x-site.section-heading
            label="Research & development / 2003 – {{ now()->year }}"
            title="Programmes and partnerships"
            :count="$stats['projects'].' projects'"
            :href="route('projects.index')"
            href-label="Project explorer"
        />

        <div class="mt-9 grid grid-cols-12 gap-4 md:gap-5">
            @foreach ($projects as $index => $project)
                <a
                    href="{{ route('projects.show', $project) }}"
                    class="bento bento--interactive col-span-12 p-6 md:p-7 {{ $index === 0 ? 'md:col-span-6 min-h-[15rem]' : 'md:col-span-3 min-h-[15rem]' }}"
                    data-reveal
                >
                    <div class="flex items-center justify-between">
                        <p class="label-mono">{{ $project->period_label }}</p>
                        @if ($project->isOngoing())
                            <span class="badge badge--positive !text-[0.6rem]">Ongoing</span>
                        @endif
                    </div>

                    <h3 class="mt-8 text-[1.05rem] leading-snug tracking-tight font-medium">{{ $project->title }}</h3>

                    @if ($project->funder)
                        <p class="mt-2 text-sm leading-relaxed text-slate">{{ $project->funder }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    {{-- 08 · Teaching --}}
    <section class="shell mt-24 md:mt-32" id="teaching" data-section>
        <div class="grid grid-cols-12 gap-4 md:gap-5">
            <div class="col-span-12 lg:col-span-5">
                <p class="label-mono">Teaching / Technology management</p>
                <h2 class="section-title mt-2">Courses and graduate training</h2>
                <p class="prose-editorial mt-4 text-sm">
                    Teaching is delivered through the Technology Management, Economics, and Policy Program and the
                    Graduate School of Engineering Practice, with an emphasis on technology strategy, innovation
                    measurement, and the economics of digital infrastructure.
                </p>
                <a href="{{ route('teaching.index') }}" class="link-inline mt-4 inline-block text-sm">Teaching record</a>
            </div>

            <div class="col-span-12 lg:col-span-7">
                @if ($courses->isNotEmpty())
                    <div class="grid gap-3">
                        @foreach ($courses as $course)
                            <a href="{{ route('teaching.show', $course) }}" class="bento bento--interactive flex items-center justify-between gap-4 p-5" data-reveal>
                                <div>
                                    <p class="label-mono">{{ $course->code ?? $course->level?->label() }}</p>
                                    <p class="mt-1.5 text-[1rem] font-medium tracking-tight">{{ $course->title }}</p>
                                </div>
                                <p class="meta-line shrink-0">{{ $course->semester }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bento bento--ivory p-6 md:p-7" data-reveal>
                        <p class="label-mono">Course catalogue / under verification</p>
                        <p class="prose-editorial mt-3 text-sm">
                            Individual course records are being checked against the current university catalogue before
                            they are published here. Supervision topics and availability are listed below.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 09 · Supervision --}}
    <section class="shell mt-24 md:mt-32" id="supervision">
        <x-site.section-heading
            label="Research supervision / availability"
            title="Working with doctoral and graduate researchers"
            :href="route('supervision')"
            href-label="Supervision details"
        />

        <div class="mt-9 grid grid-cols-12 gap-4 md:gap-5">
            @foreach ($supervisions as $index => $supervision)
                <div class="bento p-6 md:p-7 {{ $index === 0 ? 'col-span-12 md:col-span-5' : 'col-span-12 md:col-span-3' }}" data-reveal>
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[1rem] font-medium tracking-tight">{{ $supervision->level?->label() }}</p>
                        <x-site.status-badge :status="$supervision->availability" class="!text-[0.6rem]" />
                    </div>

                    <ul class="mt-5 grid gap-1.5">
                        @foreach (collect($supervision->topics ?? [])->take(3) as $topic)
                            <li class="text-sm leading-relaxed text-slate">{{ $topic }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 10 · Gallery --}}
    @if ($galleryItems->isNotEmpty())
        <section class="shell mt-24 md:mt-32" id="gallery" data-section>
            <x-site.section-heading
                label="Gallery / Selected photographs"
                title="From the field"
                :count="$galleryAlbums.' '.\Illuminate\Support\Str::plural('album', $galleryAlbums)"
                :href="route('gallery.index')"
                href-label="View all photographs"
            />

            <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
                @foreach ($galleryItems as $item)
                    <div data-parallax="16">
                        <a
                            href="{{ route('gallery.show', $item->album) }}"
                            class="gallery-tile aspect-[4/5]"
                            data-reveal
                        >
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->altText() }}" loading="lazy" decoding="async">
                            <span class="gallery-tile__label">{{ $item->album->title }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 11 · Contact --}}
    <section class="shell mt-24 md:mt-32" id="contact" data-section>
        <div class="grid grid-cols-12 gap-4 md:gap-5">
            <div class="col-span-12 md:col-span-8 rounded-[var(--radius-cell)] bg-inverse p-7 text-on-inverse md:p-10">
                <p class="label-mono !text-on-inverse-muted">Contact / collaboration</p>
                <h2 class="mt-4 text-[clamp(1.7rem,3vw,2.5rem)] leading-[1.08] tracking-[-0.03em] font-medium">
                    Research collaboration, academic invitations, and supervision enquiries.
                </h2>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="mailto:{{ $profile->email ?? config('site.email') }}" class="btn btn-primary">
                        {{ $profile->email ?? config('site.email') }}
                    </a>
                    <a href="{{ route('contact.index') }}" class="btn !border-on-inverse/20 !text-on-inverse hover:!bg-on-inverse/10">Contact form</a>
                </div>
            </div>

            <div class="col-span-12 md:col-span-4 bento bento--ivory p-7">
                <p class="label-mono">Office</p>
                <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                    Rm 320, Bldg 37, College of Engineering<br>
                    Gwanak-ro 1, Gwanak-gu<br>
                    Seoul 08826, Republic of Korea
                </p>
                <p class="mt-4 font-mono text-xs text-slate">{{ $profile->office_phone ?? '+82-2-880-8679' }}</p>
            </div>
        </div>
    </section>

</x-layouts.public>
