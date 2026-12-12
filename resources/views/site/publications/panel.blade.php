<div class="flex h-full flex-col">
    <div class="flex items-start justify-between gap-4 border-b border-rule pb-4">
        <div>
            <p class="label-mono">{{ $publication->type?->label() }} / {{ $publication->year }}</p>
            <h2 class="mt-2 text-[1.25rem] leading-snug tracking-tight font-medium">{{ $publication->title }}</h2>
        </div>

        <button
            type="button"
            class="grid size-10 shrink-0 place-items-center rounded-full border border-rule"
            data-drawer-close
            aria-label="Close publication details"
        >
            <svg class="size-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M4 4l8 8M12 4l-8 8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    <div class="mt-5">
        <p class="text-sm leading-relaxed text-ink-soft">{{ $publication->authorsLine() }}</p>
        <p class="mt-1 text-sm italic text-slate">{{ $publication->venueLine() }}</p>
    </div>

    <div class="mt-6">
        <p class="label-mono">Abstract</p>
        @if ($publication->hasAbstract())
            <p class="prose-editorial mt-2 text-sm">{{ $publication->abstract }}</p>
        @else
            <p class="mt-2 text-sm leading-relaxed text-slate">
                No verified abstract is available for this record. Bibliographic details and citations are
                transcribed from the curriculum vitae.
            </p>
            <span class="badge badge--pending mt-3">Abstract unavailable</span>
        @endif
    </div>

    @if ($publication->keywords)
        <ul class="mt-5 flex flex-wrap gap-1.5">
            @foreach ($publication->keywords as $keyword)
                <li class="chip cursor-default">{{ $keyword }}</li>
            @endforeach
        </ul>
    @endif

    <div class="mt-7 border-t border-rule pt-5">
        <p class="label-mono">Citation</p>

        <div class="mt-3 grid gap-3">
            <div>
                <p class="meta-line mb-1">APA</p>
                <pre id="panel-cite-apa" class="whitespace-pre-wrap rounded-lg bg-ivory p-3 text-[0.78rem] leading-relaxed">{{ $publication->apaCitation() }}</pre>
            </div>
            <div>
                <p class="meta-line mb-1">IEEE</p>
                <pre id="panel-cite-ieee" class="whitespace-pre-wrap rounded-lg bg-ivory p-3 text-[0.78rem] leading-relaxed">{{ $publication->ieeeCitation() }}</pre>
            </div>
            <div>
                <p class="meta-line mb-1">BibTeX</p>
                <pre id="panel-cite-bibtex" class="whitespace-pre-wrap rounded-lg bg-ivory p-3 text-[0.74rem] leading-relaxed">{{ $publication->bibtexCitation() }}</pre>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" class="chip" data-copy-target="#panel-cite-apa" data-copy-message="APA citation copied successfully.">Copy APA</button>
            <button type="button" class="chip" data-copy-target="#panel-cite-ieee" data-copy-message="IEEE citation copied successfully.">Copy IEEE</button>
            <button type="button" class="chip" data-copy-target="#panel-cite-bibtex" data-copy-message="BibTeX citation copied successfully.">Copy BibTeX</button>
        </div>
    </div>

    <div class="mt-auto flex flex-wrap gap-2 border-t border-rule pt-5">
        @if ($publication->doi)
            <a href="https://doi.org/{{ $publication->doi }}" class="btn btn-primary !min-h-10 !text-[0.82rem]" target="_blank" rel="noopener noreferrer">Open DOI</a>
        @endif

        <a href="{{ route('publications.show', $publication) }}" class="btn btn-ghost !min-h-10 !text-[0.82rem]">Full record</a>
    </div>
</div>
