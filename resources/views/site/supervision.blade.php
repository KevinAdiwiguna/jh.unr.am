<x-layouts.public
    title="Supervision"
    description="Research supervision availability for doctoral, graduate, and undergraduate researchers."
>
    <section class="shell pt-28 md:pt-32">
        <div class="grid grid-cols-12 gap-8">
            <div class="col-span-12 lg:col-span-7">
                <p class="label-mono">Research supervision / availability</p>
                <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.6rem)]">Supervision</h1>
                <p class="prose-editorial mt-4">
                    Doctoral and graduate research supervised through the Technology Management, Economics, and
                    Policy Program and the Integrated Major in Smart City Global Convergence.
                </p>
            </div>

            <div class="col-span-12 lg:col-span-5">
                <div class="bento bento--ink p-6 md:p-7">
                    <p class="label-mono">Before you apply</p>
                    <p class="mt-3 text-sm leading-relaxed text-on-inverse-muted">
                        A supervision enquiry should include a short research proposal, the intended academic level,
                        and a clear statement of how the topic connects to the research areas below.
                    </p>
                    <a href="mailto:{{ $profile->email }}" class="btn btn-primary mt-5">{{ $profile->email }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="shell mt-14">
        <div class="grid gap-4">
            @forelse ($supervisions as $supervision)
                <article class="bento p-6 md:p-8" data-reveal>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-[1.2rem] font-medium tracking-tight">{{ $supervision->level?->label() }} supervision</h2>
                        <x-site.status-badge :status="$supervision->availability" />
                    </div>

                    <div class="mt-6 grid gap-8 md:grid-cols-3">
                        <div>
                            <p class="label-mono">Research topics</p>
                            <ul class="mt-3 grid gap-1.5">
                                @foreach ($supervision->topics ?? [] as $topic)
                                    <li class="text-sm leading-relaxed text-ink-soft">{{ $topic }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div>
                            <p class="label-mono">Availability</p>
                            <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                                {{ $supervision->availability?->label() }}
                            </p>

                            @if ($supervision->showsCapacity())
                                <dl class="mt-4 grid gap-2 text-sm">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate">Total capacity</dt>
                                        <dd class="font-mono">{{ $supervision->capacity }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate">Currently supervised</dt>
                                        <dd class="font-mono">{{ $supervision->current_count }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate">Available slots</dt>
                                        <dd class="font-mono">{{ $supervision->availableSlots() }}</dd>
                                    </div>
                                </dl>
                            @else
                                <p class="mt-2 text-xs leading-relaxed text-slate">
                                    Quota figures are not published until they have been confirmed by the office.
                                </p>
                            @endif

                            @if ($supervision->application_period)
                                <p class="meta-line mt-4">Application period: {{ $supervision->application_period }}</p>
                            @endif
                        </div>

                        <div>
                            <p class="label-mono">How to apply</p>
                            @if ($supervision->application_instructions)
                                <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ $supervision->application_instructions }}</p>
                            @else
                                <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                                    Write to the office with a research proposal and the intended start term. Enquiries
                                    are reviewed against current supervision load.
                                </p>
                            @endif

                            @if ($supervision->eligibility)
                                <p class="mt-3 text-sm leading-relaxed text-slate">{{ $supervision->eligibility }}</p>
                            @endif

                            <a href="mailto:{{ $supervision->contact_email ?? $profile->email }}" class="link-inline mt-3 inline-block text-sm">
                                Contact for supervision
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bento p-10 text-center">
                    <p class="text-[1.05rem] font-medium">Supervision information is being updated</p>
                    <p class="prose-editorial mx-auto mt-2 text-sm">
                        Availability for the next academic year has not been published yet. Please contact the office
                        directly for the current position.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="shell mt-16">
        <div class="rounded-[var(--radius-cell)] border border-rule bg-cell p-6 md:p-8">
            <div class="grid gap-6 md:grid-cols-[1fr_auto] md:items-center">
                <div>
                    <p class="label-mono">Prospective students</p>
                    <p class="prose-editorial mt-2 text-sm">
                        Applications are considered against fit with the research areas and current supervision load.
                        A short, specific proposal is more useful than a general statement of interest.
                    </p>
                </div>
                <a href="{{ route('contact.index') }}" class="btn btn-primary">Contact the office</a>
            </div>
        </div>
    </section>

</x-layouts.public>
