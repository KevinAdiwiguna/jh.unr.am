<x-layouts.public title="Projects" description="Research and development projects directed by Dr. JunSeok Ioseph Hwang.">

    <section class="shell pt-28 md:pt-32">
        <p class="label-mono">Research & development / 2003 – {{ now()->year }}</p>
        <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.6rem)]">Projects</h1>
        <p class="prose-editorial mt-4">
            Programmes in smart-city development, technology policy, appropriate technology, and international
            research capacity building, delivered with governments, universities, and multilateral organisations.
        </p>
    </section>

    <section class="shell mt-12">
        <form method="GET" action="{{ route('projects.index') }}" class="rounded-[var(--radius-cell)] border border-rule bg-cell p-5 md:p-6" role="search">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-5">
                    <label for="search" class="field-label">Search projects</label>
                    <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" class="field-input" placeholder="e.g. smart city, ASEAN, World Bank">
                </div>

                <div class="md:col-span-3">
                    <label for="partner" class="field-label">Partner</label>
                    <input id="partner" name="partner" type="search" value="{{ $filters['partner'] ?? '' }}" class="field-input" placeholder="e.g. World Bank">
                </div>

                <div class="md:col-span-2">
                    <label for="status" class="field-label">Status</label>
                    <select id="status" name="status" class="field-input" data-auto-submit>
                        <option value="">All</option>
                        <option value="ongoing" @selected(($filters['status'] ?? '') === 'ongoing')>Ongoing</option>
                        <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Completed</option>
                    </select>
                </div>

                <div class="flex items-end gap-2 md:col-span-2">
                    <button type="submit" class="btn btn-primary !px-4">Filter</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-ghost !px-4">Reset</a>
                </div>
            </div>
        </form>
    </section>

    <section class="shell mt-8">
        <p class="meta-line border-b border-rule pb-3">
            <span data-count="{{ $projects->total() }}">{{ number_format($projects->total()) }}</span>
            {{ \Illuminate\Support\Str::plural('project', $projects->total()) }}
        </p>

        @forelse ($projects as $index => $project)
            <article class="grid gap-2 border-b border-rule py-5 md:grid-cols-[10rem_1fr_auto] md:gap-6" data-reveal>
                <p class="meta-line">{{ $project->period_label }}</p>

                <div class="min-w-0">
                    <h2 class="text-[1rem] font-medium leading-snug tracking-tight">
                        <a href="{{ route('projects.show', $project) }}" class="transition-colors hover:text-cobalt">{{ $project->title }}</a>
                    </h2>
                    @if ($project->funder)
                        <p class="mt-1 text-sm text-slate">{{ $project->funder }}</p>
                    @endif
                </div>

                <div class="flex items-start gap-2 md:justify-end">
                    @if ($project->isOngoing())
                        <span class="badge badge--positive !text-[0.6rem]">Ongoing</span>
                    @else
                        <span class="badge badge--archived !text-[0.6rem]">Completed</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="bento mt-6 p-10 text-center">
                <p class="text-[1.05rem] font-medium">No projects found</p>
                <p class="prose-editorial mx-auto mt-2 text-sm">No projects match these filters. Clear them to see the full record.</p>
                <a href="{{ route('projects.index') }}" class="btn btn-ghost mt-5">Clear filters</a>
            </div>
        @endforelse

        {{ $projects->links('vendor.pagination.site') }}
    </section>

</x-layouts.public>
