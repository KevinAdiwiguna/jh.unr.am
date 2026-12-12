<x-layouts.public title="About" :description="$profile->bio_short">

    <div class="reading-progress" data-reading-progress aria-hidden="true"><span></span></div>

    <section class="shell pt-28 md:pt-32">
        <div class="grid grid-cols-12 gap-8 md:gap-12">
            <div class="col-span-12 lg:col-span-4">
                <p class="label-mono">Profile / full biography</p>
                <h1 class="display-name mt-4 !text-[clamp(2.1rem,4.4vw,3.2rem)]">
                    {{ $profile->name }}
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-slate">{{ $profile->title }}</p>

                @if ($profile->photo_path)
                    <div
                        class="mt-6 overflow-hidden rounded-[var(--radius-cell)] border border-rule"
                        data-media-parallax
                        data-reveal="mask"
                    >
                        <img
                            src="{{ asset('storage/'.$profile->photo_path) }}"
                            alt="Portrait of {{ $profile->name }}"
                            class="aspect-[4/5] w-full object-cover object-[center_20%]"
                            width="720"
                            height="818"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                @endif

                <dl class="mt-8 grid gap-4 border-t border-rule pt-6 text-sm">
                    <div>
                        <dt class="label-mono">Institution</dt>
                        <dd class="mt-1">{{ $profile->institution }}</dd>
                    </div>
                    <div>
                        <dt class="label-mono">Department</dt>
                        <dd class="mt-1">{{ $profile->department }}</dd>
                    </div>
                    <div>
                        <dt class="label-mono">Office</dt>
                        <dd class="mt-1 leading-relaxed text-slate">{{ $profile->office_address }}</dd>
                    </div>
                    <div>
                        <dt class="label-mono">Email</dt>
                        <dd class="mt-1">
                            <a href="mailto:{{ $profile->email }}" class="link-inline">{{ $profile->email }}</a>
                        </dd>
                    </div>
                </dl>

                <a href="{{ $profile->cvUrl() }}" class="btn btn-primary mt-8" download>
                    Download CV
                </a>
                <p class="meta-line mt-2">{{ config('site.cv.label') }} · Updated {{ $profile->cv_updated_at?->format('F Y') ?? 'March 2025' }}</p>
            </div>

            <div class="col-span-12 lg:col-span-8">
                <div class="prose-editorial prose-editorial--serif text-[1.02rem]">
                    @foreach (preg_split('/\n\s*\n/', (string) $profile->bio_full) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-3 sm:grid-cols-2">
                    @foreach ($profile->research_summary ? [['Research focus', $profile->research_summary]] : [] as $item)
                        <div class="bento p-5">
                            <p class="label-mono">{{ $item[0] }}</p>
                            <p class="mt-2 text-sm leading-relaxed">{{ $item[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="shell mt-24">
        <x-site.section-heading label="Education" title="Degrees and dissertations" />

        <div class="mt-8 grid gap-4 md:grid-cols-3">
            @foreach ($degrees as $degree)
                <article class="bento p-6" data-reveal>
                    <div class="flex items-baseline justify-between">
                        <p class="text-[1.05rem] font-medium tracking-tight">{{ $degree->degree }}</p>
                        <p class="meta-line">{{ $degree->periodLabel() }}</p>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-slate">{{ $degree->field }}</p>
                    <p class="mt-4 text-sm font-medium">{{ $degree->institution }}</p>
                    <p class="mt-0.5 text-xs text-slate">{{ $degree->location }}</p>
                    @if ($degree->thesis_title)
                        <p class="mt-4 border-t border-rule pt-3 text-xs leading-relaxed text-slate italic">{{ $degree->thesis_title }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="shell mt-24">
        <x-site.section-heading label="Academic record" title="Appointments and positions" />

        <div class="mt-8 grid gap-10">
            @foreach ($appointmentGroups as $group)
                <div>
                    <p class="label-mono">{{ $group['label'] }}</p>
                    <div class="mt-3">
                        @foreach ($group['items'] as $appointment)
                            <div class="grid gap-1 border-t border-rule py-4 md:grid-cols-[11rem_1fr] md:gap-6" data-reveal>
                                <p class="meta-line">{{ $appointment->period_label }}</p>
                                <div>
                                    <p class="text-[0.98rem] font-medium tracking-tight">{{ $appointment->position }}</p>
                                    <p class="mt-0.5 text-sm text-slate">{{ $appointment->organization }}</p>
                                    @if ($appointment->location)
                                        <p class="mt-0.5 text-xs text-slate">{{ $appointment->location }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if ($awards->isNotEmpty())
        <section class="shell mt-24" id="awards">
            <x-site.section-heading label="Recognition" title="Awards and honours" :count="$awards->count().' records'" />

            <div class="mt-8 grid gap-3">
                @foreach ($awards as $award)
                    <div class="grid gap-2 border-t border-rule py-4 md:grid-cols-[5rem_1fr] md:gap-6" data-reveal>
                        <p class="meta-line">{{ $award->year ?? '—' }}</p>
                        <div>
                            <p class="text-[0.98rem] font-medium tracking-tight">{{ $award->title }}</p>
                            @if ($award->organization)
                                <p class="mt-0.5 text-sm text-slate">{{ $award->organization }}</p>
                            @endif
                            @if ($award->description)
                                <p class="mt-1.5 max-w-3xl text-sm leading-relaxed text-slate">{{ $award->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($books->isNotEmpty())
        <section class="shell mt-24" id="books">
            <x-site.section-heading label="Books & academic writing" title="Books and volumes" :count="$books->count().' titles'" />

            <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($books as $book)
                    <article class="bento bento--interactive p-5" data-reveal>
                        <div class="bento-media aspect-[3/4] bg-ivory">
                            @if ($book->cover_path)
                                <img src="{{ asset('storage/'.$book->cover_path) }}" alt="Cover of {{ $book->title }}" loading="lazy">
                            @else
                                <div class="flex h-full flex-col justify-between p-4">
                                    <p class="label-mono">JCI press</p>
                                    <p class="text-lg font-medium leading-tight tracking-tight">{{ $book->title }}</p>
                                    <p class="font-mono text-xs text-slate">{{ $book->year }}</p>
                                </div>
                            @endif
                        </div>
                        <p class="mt-4 text-sm font-medium leading-snug">{{ $book->title }}</p>
                        <p class="mt-1 text-xs text-slate">{{ $book->publisher }}{{ $book->year ? ', '.$book->year : '' }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($activities->isNotEmpty())
        <section class="shell mt-24">
            <x-site.section-heading label="Academic activities" title="Conferences, symposia, and seminars" />

            <div class="mt-6">
                @foreach ($activities as $activity)
                    <div class="grid gap-1 border-t border-rule py-3.5 md:grid-cols-[8rem_1fr_auto] md:gap-6" data-reveal>
                        <p class="meta-line">{{ $activity->period_label ?? $activity->activity_date?->format('Y') }}</p>
                        <div>
                            <p class="text-sm font-medium">{{ $activity->title }}</p>
                            @if ($activity->description)
                                <p class="mt-0.5 max-w-3xl text-sm leading-relaxed text-slate">{{ $activity->description }}</p>
                            @endif
                        </div>
                        <p class="font-mono text-[0.65rem] uppercase tracking-[0.08em] text-slate">{{ $activity->type?->label() }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</x-layouts.public>
