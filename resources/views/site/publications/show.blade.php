<x-layouts.public
    :title="$publication->title"
    :description="$publication->authorsLine().' — '.$publication->venueLine()"
    type="article"
>
    <div class="reading-progress" data-reading-progress aria-hidden="true"><span></span></div>

    <section class="shell pt-28 md:pt-32">
        <a href="{{ route('publications.index') }}" class="meta-line underline underline-offset-4">Publications</a>

        <div class="mt-6 grid grid-cols-12 gap-8">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">{{ $publication->type?->label() }} / {{ $publication->year }}</p>

                <h1 class="mt-4 text-[clamp(1.7rem,3.4vw,2.6rem)] leading-[1.14] tracking-[-0.025em] font-medium">
                    {{ $publication->title }}
                </h1>

                <p class="mt-5 text-[0.95rem] leading-relaxed text-ink-soft">{{ $publication->authorsLine() }}</p>
                <p class="mt-1 text-sm italic text-slate">{{ $publication->venueLine() }}</p>

                <div class="mt-8 flex flex-wrap gap-2">
                    @if ($publication->doi)
                        <a href="https://doi.org/{{ $publication->doi }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                            Open DOI
                        </a>
                    @endif
                    @if ($publication->url)
                        <a href="{{ $publication->url }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">Official publication</a>
                    @endif
                    <button type="button" class="btn btn-ghost" data-copy-target="#cite-apa" data-copy-message="APA citation copied successfully.">Copy APA</button>
                    <button type="button" class="btn btn-ghost" data-copy-target="#cite-ieee" data-copy-message="IEEE citation copied successfully.">Copy IEEE</button>
                    <button type="button" class="btn btn-ghost" data-copy-target="#cite-bibtex" data-copy-message="BibTeX citation copied successfully.">Copy BibTeX</button>
                </div>

                <div class="mt-10 border-t border-rule pt-8">
                    <h2 class="label-mono">Abstract</h2>

                    @if ($publication->hasAbstract())
                        <p class="prose-editorial mt-3">{{ $publication->abstract }}</p>
                    @else
                        <p class="prose-editorial mt-3 text-sm text-slate">
                            No verified abstract is available for this record. The citation and bibliographic details
                            below are transcribed from the curriculum vitae; the abstract will be added once it can be
                            confirmed against the published article.
                        </p>
                        <span class="badge badge--pending mt-4">Abstract unavailable</span>
                    @endif

                    @if ($publication->keywords)
                        <ul class="mt-6 flex flex-wrap gap-2">
                            @foreach ($publication->keywords as $keyword)
                                <li class="chip cursor-default">{{ $keyword }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-10 border-t border-rule pt-8">
                    <h2 class="label-mono">Citation</h2>

                    <div class="mt-4 grid gap-4">
                        <div>
                            <p class="meta-line mb-1">APA</p>
                            <pre id="cite-apa" class="whitespace-pre-wrap rounded-lg bg-ivory p-4 text-[0.82rem] leading-relaxed">{{ $publication->apaCitation() }}</pre>
                        </div>
                        <div>
                            <p class="meta-line mb-1">IEEE</p>
                            <pre id="cite-ieee" class="whitespace-pre-wrap rounded-lg bg-ivory p-4 text-[0.82rem] leading-relaxed">{{ $publication->ieeeCitation() }}</pre>
                        </div>
                        <div>
                            <p class="meta-line mb-1">BibTeX</p>
                            <pre id="cite-bibtex" class="whitespace-pre-wrap rounded-lg bg-ivory p-4 text-[0.78rem] leading-relaxed">{{ $publication->bibtexCitation() }}</pre>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="bento bento--ivory p-6">
                    <p class="label-mono">Record details</p>

                    <dl class="mt-4 grid gap-3 text-sm">
                        <div>
                            <dt class="text-xs text-slate">Year</dt>
                            <dd class="mt-0.5 font-mono">{{ $publication->year }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate">Type</dt>
                            <dd class="mt-0.5">{{ $publication->type?->label() }}</dd>
                        </div>
                        @if ($publication->venue)
                            <div>
                                <dt class="text-xs text-slate">Journal or conference</dt>
                                <dd class="mt-0.5">{{ $publication->venue }}</dd>
                            </div>
                        @endif
                        @if ($publication->volume)
                            <div>
                                <dt class="text-xs text-slate">Volume</dt>
                                <dd class="mt-0.5 font-mono">{{ $publication->volume }}{{ $publication->issue ? ' ('.$publication->issue.')' : '' }}</dd>
                            </div>
                        @endif
                        @if ($publication->pages)
                            <div>
                                <dt class="text-xs text-slate">Pages</dt>
                                <dd class="mt-0.5 font-mono">{{ $publication->pages }}</dd>
                            </div>
                        @endif
                        @if ($publication->publisher)
                            <div>
                                <dt class="text-xs text-slate">Publisher</dt>
                                <dd class="mt-0.5">{{ $publication->publisher }}</dd>
                            </div>
                        @endif
                        @if ($publication->doi)
                            <div>
                                <dt class="text-xs text-slate">DOI</dt>
                                <dd class="mt-0.5 break-all font-mono text-xs">{{ $publication->doi }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($publication->researchArea)
                        <a href="{{ route('research.show', $publication->researchArea) }}" class="link-inline mt-5 inline-block text-sm">
                            {{ $publication->researchArea->title }}
                        </a>
                    @endif

                    <p class="mt-6 border-t border-rule pt-4 text-xs leading-relaxed text-slate">
                        Source: {{ $publication->source ?? 'Curriculum Vitae, English edition, 30 March 2025' }}.
                        @if ($publication->verified_at)
                            Verified {{ $publication->verified_at->format('j F Y') }}.
                        @endif
                    </p>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="shell mt-20">
            <x-site.section-heading label="Related work" title="In the same research area" />
            <div class="mt-6">
                @foreach ($related as $item)
                    <x-site.publication-row :publication="$item" />
                @endforeach
            </div>
        </section>
    @endif


@push('head')
    <script type="application/ld+json">
        {{ Js::from([
            '@context' => 'https://schema.org',
            '@type' => $publication->type?->isJournal() ? 'ScholarlyArticle' : 'Article',
            'headline' => $publication->title,
            'author' => $publication->authorsLine(),
            'datePublished' => (string) $publication->year,
            'isPartOf' => $publication->venue ? ['@type' => 'Periodical', 'name' => $publication->venue] : null,
            'identifier' => $publication->doi ? 'https://doi.org/'.$publication->doi : null,
            'url' => route('publications.show', $publication),
            'abstract' => $publication->abstract,
        ]) }}
    </script>
@endpush

</x-layouts.public>
