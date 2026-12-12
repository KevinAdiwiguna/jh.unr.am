<x-layouts.public :title="$course->title" :description="$course->description ?? $course->title">

    <section class="shell pt-28 md:pt-32">
        <a href="{{ route('teaching.index') }}" class="meta-line underline underline-offset-4">Teaching</a>

        <div class="mt-6 grid grid-cols-12 gap-8">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">{{ $course->code ?? $course->level?->label() }} / {{ $course->semester }}</p>
                <h1 class="display-name mt-4 !text-[clamp(1.8rem,3.6vw,2.8rem)]">{{ $course->title }}</h1>

                @if ($course->description)
                    <p class="prose-editorial mt-5">{{ $course->description }}</p>
                @endif

                @if ($course->objectives)
                    <div class="mt-8 border-t border-rule pt-6">
                        <h2 class="label-mono">Learning objectives</h2>
                        <ul class="mt-3 grid gap-2">
                            @foreach ($course->objectives as $objective)
                                <li class="flex gap-2 text-sm leading-relaxed text-ink-soft">
                                    <span class="mt-2 size-1 shrink-0 rounded-full bg-cobalt" aria-hidden="true"></span>
                                    {{ $objective }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="bento bento--ivory p-6">
                    <p class="label-mono">Course details</p>

                    <dl class="mt-4 grid gap-3 text-sm">
                        @if ($course->code)
                            <div><dt class="text-xs text-slate">Course code</dt><dd class="mt-0.5 font-mono">{{ $course->code }}</dd></div>
                        @endif
                        <div><dt class="text-xs text-slate">Level</dt><dd class="mt-0.5">{{ $course->level?->label() }}</dd></div>
                        @if ($course->semester)
                            <div><dt class="text-xs text-slate">Semester</dt><dd class="mt-0.5">{{ $course->semester }}</dd></div>
                        @endif
                        @if ($course->language)
                            <div><dt class="text-xs text-slate">Language</dt><dd class="mt-0.5">{{ $course->language }}</dd></div>
                        @endif
                    </dl>

                    @if ($course->syllabus_path)
                        <a href="{{ asset('storage/'.$course->syllabus_path) }}" class="btn btn-ghost mt-5 w-full" download>Syllabus (PDF)</a>
                    @endif

                    @if ($course->materials_path)
                        <a href="{{ asset('storage/'.$course->materials_path) }}" class="btn btn-ghost mt-2 w-full" download>Course materials</a>
                    @endif
                </div>
            </aside>
        </div>
    </section>

</x-layouts.public>
