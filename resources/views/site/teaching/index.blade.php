<x-layouts.public title="Teaching" description="Courses and graduate training at Seoul National University.">

    <section class="shell pt-28 md:pt-32">
        <p class="label-mono">Teaching / Technology management</p>
        <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.6rem)]">Teaching</h1>
        <p class="prose-editorial mt-4">
            Graduate training in technology management, innovation, and technology policy through the Technology
            Management, Economics, and Policy Program and the Graduate School of Engineering Practice.
        </p>
    </section>

    <section class="shell mt-12">
        @php
            $hasCourses = $groups->contains(fn ($group) => $group['courses']->isNotEmpty());
        @endphp

        @if ($hasCourses)
            <div class="grid gap-12">
                @foreach ($groups as $group)
                    @if ($group['courses']->isNotEmpty())
                        <div>
                            <div class="flex items-baseline justify-between border-b border-rule pb-3">
                                <h2 class="text-[1.1rem] font-medium tracking-tight">{{ $group['label'] }}</h2>
                                <p class="meta-line">{{ $group['courses']->count() }} courses</p>
                            </div>

                            <div class="mt-2">
                                @foreach ($group['courses'] as $course)
                                    <a href="{{ route('teaching.show', $course) }}" class="grid gap-2 border-b border-rule py-4 transition-colors hover:text-cobalt md:grid-cols-[7rem_1fr_10rem]" data-reveal>
                                        <p class="meta-line">{{ $course->code ?? '—' }}</p>
                                        <p class="font-medium">{{ $course->title }}</p>
                                        <p class="meta-line md:text-right">{{ $course->semester }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="bento bento--ivory p-8 md:p-10">
                <p class="label-mono">Course catalogue / under verification</p>
                <h2 class="mt-3 text-[1.3rem] font-medium tracking-tight">Course records are being verified</h2>
                <p class="prose-editorial mt-3 text-sm">
                    Individual course pages are published only after the title, code, semester, and syllabus have been
                    confirmed against the current university catalogue. Rather than list courses that may no longer be
                    offered, this section stays empty until that check is complete.
                </p>
                <p class="prose-editorial mt-3 text-sm">
                    Supervision topics and current availability are listed on the
                    <a href="{{ route('supervision') }}" class="link-inline">supervision page</a>.
                </p>
            </div>
        @endif

        <div class="mt-16">
            <div class="flex items-baseline justify-between border-b border-rule pb-3">
                <h2 class="text-[1.1rem] font-medium tracking-tight">Research supervision</h2>
                <a href="{{ route('supervision') }}" class="meta-line underline underline-offset-4">Availability</a>
            </div>

            <div class="mt-4 grid gap-3 md:grid-cols-3">
                @foreach ($supervisions as $supervision)
                    <div class="bento p-5" data-reveal>
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-medium">{{ $supervision->level?->label() }}</p>
                            <x-site.status-badge :status="$supervision->availability" class="!text-[0.6rem]" />
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate">
                            {{ collect($supervision->topics ?? [])->take(2)->implode(' · ') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
