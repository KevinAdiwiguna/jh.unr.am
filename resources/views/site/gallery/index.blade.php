<x-layouts.public
    title="Gallery"
    description="Photographs from research programmes, conferences, and academic life, published with permission."
>
    <section class="shell pt-28 md:pt-32">
        <div class="grid grid-cols-12 items-end gap-6">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">Photographs / Selected record</p>
                <h1 class="display-name mt-4 !text-[clamp(2.4rem,5.2vw,3.8rem)]">Gallery</h1>
                <p class="prose-editorial mt-5">
                    Photographs from research programmes, conferences, and academic life. Each album is published
                    only after its captions, credits, and permissions have been checked.
                </p>
            </div>

            <div class="col-span-12 lg:col-span-4">
                <dl class="grid grid-cols-2 gap-4 lg:text-right">
                    <div class="border-t border-rule pt-3">
                        <dt class="label-mono">Albums</dt>
                        <dd class="mt-1.5 font-mono text-[1.6rem] leading-none">
                            <span data-count="{{ $albums->count() }}">{{ number_format($albums->count()) }}</span>
                        </dd>
                    </div>
                    <div class="border-t border-rule pt-3">
                        <dt class="label-mono">Photographs</dt>
                        <dd class="mt-1.5 font-mono text-[1.6rem] leading-none">
                            <span data-count="{{ $photoCount }}">{{ number_format($photoCount) }}</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <section class="shell mt-12 md:mt-16">
        @if ($albums->isEmpty())
            <div class="bento bento--ivory p-7 md:p-10" data-reveal>
                <p class="label-mono">No albums published</p>
                <h2 class="section-title mt-3">Photographs are being prepared</h2>
                <p class="prose-editorial mt-3 text-sm">
                    Albums appear here once their photographs, captions, and permissions have been verified.
                    In the meantime, the academic record is available through the research and publication pages.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('research.index') }}" class="btn btn-ghost">Research areas</a>
                    <a href="{{ route('publications.index') }}" class="btn btn-ghost">Publications</a>
                </div>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 md:gap-5">
                @foreach ($albums as $album)
                    <a
                        href="{{ route('gallery.show', $album) }}"
                        class="bento bento--interactive group overflow-hidden"
                        data-reveal
                    >
                        <div class="bento-media aspect-[16/10] rounded-none" data-media-parallax>
                            @if ($cover = $album->coverUrl())
                                <img src="{{ $cover }}" alt="" loading="lazy" decoding="async">
                            @else
                                <div class="grid h-full place-items-center bg-ivory">
                                    <span class="label-mono">No cover photograph</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-start justify-between gap-4 p-5 md:p-6">
                            <div class="min-w-0">
                                <p class="label-mono">{{ $album->periodLine() ?: 'Album' }}</p>
                                <h2 class="mt-2 text-[1.15rem] leading-snug tracking-tight font-medium">{{ $album->title }}</h2>
                                @if ($album->location)
                                    <p class="mt-1 text-sm text-slate">{{ $album->location }}</p>
                                @endif
                            </div>
                            <p class="meta-line shrink-0">
                                {{ $album->photographs_count }} {{ \Illuminate\Support\Str::plural('photograph', $album->photographs_count) }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @if ($latest->isNotEmpty())
        <section class="shell mt-16 md:mt-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="label-mono">Latest additions</p>
                    <h2 class="section-title mt-2">Recently published photographs</h2>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
                @foreach ($latest as $item)
                    <div data-parallax="12">
                        <a
                            href="{{ route('gallery.show', $item->album) }}"
                            class="gallery-tile aspect-square"
                            data-reveal
                        >
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->altText() }}" loading="lazy" decoding="async">
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
