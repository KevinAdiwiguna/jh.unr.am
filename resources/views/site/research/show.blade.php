<x-layouts.public :title="$researchArea->title" :description="$researchArea->description">

    <section class="shell pt-28 md:pt-32">
        <a href="{{ route('research.index') }}" class="meta-line underline underline-offset-4">Research</a>

        <h1 class="display-name mt-4 !text-[clamp(2rem,4.4vw,3.2rem)]">{{ $researchArea->title }}</h1>
        <p class="prose-editorial mt-4">{{ $researchArea->description }}</p>

        @if ($researchArea->keywords)
            <ul class="mt-6 flex flex-wrap gap-2">
                @foreach ($researchArea->keywords as $keyword)
                    <li class="chip cursor-default">{{ $keyword }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="shell mt-16">
        <x-site.section-heading
            label="Related publications"
            :title="'Work in '.mb_strtolower($researchArea->title)"
            :count="$publications->count().' shown'"
            :href="route('publications.index', ['area' => $researchArea->id])"
            href-label="Filter the publication explorer"
        />

        <div class="mt-6">
            @forelse ($publications as $publication)
                <x-site.publication-row :publication="$publication" />
            @empty
                <div class="bento p-8 text-center">
                    <p class="prose-editorial mx-auto">No publications are linked to this research area yet.</p>
                </div>
            @endforelse
        </div>
    </section>

</x-layouts.public>
