@php
    $hasFilters = collect($filters)->filter(fn ($value) => filled($value) && $value !== 'newest')->isNotEmpty();
@endphp

<x-layouts.public
    title="Publications"
    description="Searchable record of journal articles, conference papers, and books by Dr. JunSeok Ioseph Hwang."
>
    <section class="shell pt-28 md:pt-32">
        <div class="grid grid-cols-12 items-end gap-6">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">
                    Publications / <span data-count="{{ $total }}">{{ number_format($total) }}</span> records
                </p>
                <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.6rem)]">Publication explorer</h1>
                <p class="prose-editorial mt-4">
                    Journal articles, conference papers, and books, ordered by publication year. Every record is
                    transcribed from the curriculum vitae; abstracts and DOIs appear only where they have been verified.
                </p>
            </div>
        </div>
    </section>

    <section class="shell mt-12">
        <form method="GET" action="{{ route('publications.index') }}" class="rounded-[var(--radius-cell)] border border-rule bg-cell p-5 md:p-6" role="search">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="search" class="field-label">Search title or venue</label>
                    <input id="search" name="search" type="search" value="{{ $filters['search'] }}" class="field-input" placeholder="e.g. spectrum, innovation, network">
                </div>

                <div class="md:col-span-3">
                    <label for="author" class="field-label">Author</label>
                    <input id="author" name="author" type="search" value="{{ $filters['author'] }}" class="field-input" placeholder="e.g. Hwang, J.">
                </div>

                <div class="md:col-span-2">
                    <label for="year" class="field-label">Year</label>
                    <select id="year" name="year" class="field-input" data-auto-submit>
                        <option value="">All years</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((string) $filters['year'] === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="type" class="field-label">Publication type</label>
                    <select id="type" name="type" class="field-input" data-auto-submit>
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($filters['type'] === $value)>
                                {{ $label }} ({{ $typeCounts[$value] ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label for="area" class="field-label">Research area</label>
                    <select id="area" name="area" class="field-input" data-auto-submit>
                        <option value="">All research areas</option>
                        @foreach ($researchAreas as $area)
                            <option value="{{ $area->id }}" @selected((string) $filters['area'] === (string) $area->id)>{{ $area->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="sort" class="field-label">Order</label>
                    <select id="sort" name="sort" class="field-input" data-auto-submit>
                        <option value="newest" @selected($filters['sort'] === 'newest')>Newest first</option>
                        <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
                    </select>
                </div>

                <div class="flex items-end gap-2 md:col-span-5">
                    <button type="submit" class="btn btn-primary">Apply filters</button>
                    @if ($hasFilters)
                        <a href="{{ route('publications.index') }}" class="btn btn-ghost">Clear filters</a>
                    @endif
                </div>
            </div>
        </form>
    </section>

    <section class="shell mt-10">
        <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-rule pb-3">
            <p class="meta-line">
                <span data-count="{{ $total }}">{{ number_format($total) }}</span>
                {{ \Illuminate\Support\Str::plural('publication', $total) }} found
            </p>
            @if ($hasFilters)
                <p class="meta-line">Filters active</p>
            @endif
        </div>

        @forelse ($publications as $publication)
            <x-site.publication-row :publication="$publication" />
        @empty
            <div class="bento mt-6 p-10 text-center">
                <p class="text-[1.05rem] font-medium">No publications found</p>
                <p class="prose-editorial mx-auto mt-2 text-sm">
                    No records match these filters. Try a broader search, or clear the filters to see the full collection.
                </p>
                <a href="{{ route('publications.index') }}" class="btn btn-ghost mt-5">Clear filters</a>
            </div>
        @endforelse

        {{ $publications->links('vendor.pagination.site') }}
    </section>

</x-layouts.public>
