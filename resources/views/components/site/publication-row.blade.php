@props(['publication', 'compact' => false])

<article class="pub-row" data-reveal>
    <p class="pub-row__year">{{ $publication->year }}</p>

    <div class="min-w-0">
        <h3 class="pub-row__title">
            <a href="{{ route('publications.show', $publication) }}" class="focus-visible:outline-offset-4">
                {{ $publication->title }}
            </a>
        </h3>

        @if ($publication->authorsLine())
            <p class="pub-row__meta">{{ $publication->authorsLine() }}</p>
        @endif

        @if ($publication->venueLine())
            <p class="pub-row__meta italic">{{ $publication->venueLine() }}</p>
        @endif

        <p class="mt-1.5 font-mono text-[0.68rem] uppercase tracking-[0.08em] text-slate/80">
            {{ $publication->type?->label() }}
        </p>
    </div>

    <div class="pub-row__actions">
        @if ($publication->hasAbstract())
            <button
                type="button"
                class="chip"
                data-drawer-trigger="{{ route('publications.panel', $publication) }}"
            >
                Read abstract
            </button>
        @endif

        @if ($publication->doi)
            <a
                href="https://doi.org/{{ $publication->doi }}"
                class="chip"
                target="_blank"
                rel="noopener noreferrer"
            >
                DOI
                <span class="sr-only">(opens in a new tab)</span>
            </a>
        @elseif ($publication->url)
            <a
                href="{{ $publication->url }}"
                class="chip"
                target="_blank"
                rel="noopener noreferrer"
            >
                Publication
                <span class="sr-only">(opens in a new tab)</span>
            </a>
        @endif
    </div>
</article>
