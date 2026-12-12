<x-layouts.public title="Research" description="Research areas, publications, and projects.">

    <section class="shell pt-28 md:pt-32">
        <p class="label-mono">Research / {{ str_pad((string) $researchAreas->count(), 2, '0', STR_PAD_LEFT) }} areas</p>
        <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.6rem)]">Research</h1>
        <p class="prose-editorial mt-4">
            Work spanning technological innovation, emerging technology, science and technology policy, and the
            economics and governance of digital networks.
        </p>
    </section>

    <section class="shell mt-14">
        <div class="grid grid-cols-12 gap-4 md:gap-5">
            @foreach ($researchAreas as $index => $area)
                <a
                    href="{{ route('research.show', $area) }}"
                    class="bento bento--interactive col-span-12 flex flex-col justify-between p-6 md:p-8 md:col-span-6 {{ $index === 0 ? 'lg:col-span-7' : 'lg:col-span-5' }}"
                    data-reveal
                >
                    <div class="flex items-start justify-between gap-4">
                        <p class="label-mono">0{{ $index + 1 }}</p>
                        <p class="meta-line">{{ $area->publications_count }} publications</p>
                    </div>

                    <div class="mt-10">
                        <h2 class="text-[1.3rem] leading-snug tracking-tight font-medium">{{ $area->title }}</h2>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate">{{ $area->description }}</p>

                        @if ($area->keywords)
                            <ul class="mt-4 flex flex-wrap gap-1.5">
                                @foreach (collect($area->keywords)->take(4) as $keyword)
                                    <li class="font-mono text-[0.65rem] uppercase tracking-[0.06em] text-slate">{{ $keyword }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>

</x-layouts.public>
