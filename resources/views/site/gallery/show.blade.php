<x-layouts.public
    :title="$album->title.' — Gallery'"
    :description="$album->description ?: 'Photographs from '.$album->title.'.'"
>
    <section class="shell pt-28 md:pt-32">
        <a href="{{ route('gallery.index') }}" class="link-inline text-sm">&larr; All albums</a>

        <div class="mt-6 grid grid-cols-12 items-end gap-6">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">
                    Gallery
                    @if ($album->periodLine()) / {{ $album->periodLine() }} @endif
                    @if ($album->location) / {{ $album->location }} @endif
                </p>
                <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.5rem)]">{{ $album->title }}</h1>

                @if ($album->description)
                    <p class="prose-editorial mt-5">{{ $album->description }}</p>
                @endif
            </div>

            <div class="col-span-12 lg:col-span-4 lg:text-right">
                <p class="meta-line">{{ $items->count() }} {{ \Illuminate\Support\Str::plural('photograph', $items->count()) }}</p>
            </div>
        </div>
    </section>

    <section class="shell mt-10 md:mt-14">
        @if ($items->isEmpty())
            <div class="bento bento--ivory p-7 md:p-9">
                <p class="label-mono">No photographs published</p>
                <p class="prose-editorial mt-3 text-sm">
                    Photographs for this album are still being checked. They will be published once captions,
                    credits, and permissions have been confirmed.
                </p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
                @foreach ($items as $item)
                    <figure class="m-0">
                        <a
                            href="{{ $item->imageUrl() }}"
                            class="gallery-tile aspect-[4/3]"
                            data-lightbox-trigger
                            data-full="{{ $item->imageUrl() }}"
                            data-alt="{{ $item->altText() }}"
                            data-caption="{{ $item->caption }}"
                            data-credit="{{ $item->credit }}"
                        >
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->altText() }}" loading="lazy" decoding="async">
                        </a>

                        @if ($item->caption || $item->credit)
                            <figcaption class="mt-2 text-xs leading-relaxed text-slate">
                                @if ($item->caption)
                                    <span class="text-ink-soft">{{ $item->caption }}</span>
                                @endif
                                @if ($item->credit)
                                    <span class="block font-mono text-[0.62rem] uppercase tracking-[0.1em]">{{ $item->credit }}</span>
                                @endif
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
    </section>

    @if ($moreAlbums->isNotEmpty())
        <section class="shell mt-16 md:mt-20">
            <p class="label-mono">More albums</p>

            <div class="mt-4 grid gap-3 md:grid-cols-3 md:gap-4">
                @foreach ($moreAlbums as $other)
                    <a href="{{ route('gallery.show', $other) }}" class="bento bento--interactive flex items-center justify-between gap-4 p-5">
                        <div>
                            <p class="label-mono">{{ $other->periodLine() ?: 'Album' }}</p>
                            <p class="mt-1.5 text-sm font-medium tracking-tight">{{ $other->title }}</p>
                        </div>
                        <p class="meta-line shrink-0">{{ $other->photographs_count }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <dialog class="lightbox" data-lightbox aria-label="Photograph preview">
        <div class="lightbox__inner">
            <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close photograph preview">
                <svg class="size-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="m3.5 3.5 9 9m0-9-9 9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                </svg>
            </button>

            <img data-lightbox-image src="" alt="">

            <div class="lightbox__caption">
                <p data-lightbox-caption class="text-sm leading-relaxed"></p>
                <p data-lightbox-credit class="meta-line mt-1"></p>
            </div>
        </div>
    </dialog>
</x-layouts.public>
