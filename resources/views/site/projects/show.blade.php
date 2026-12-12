<x-layouts.public :title="$project->title" :description="$project->description ?? $project->title">

    <section class="shell pt-28 md:pt-32">
        <a href="{{ route('projects.index') }}" class="meta-line underline underline-offset-4">Projects</a>

        <div class="mt-6 grid grid-cols-12 gap-8">
            <div class="col-span-12 lg:col-span-8">
                <p class="label-mono">{{ $project->period_label }}</p>
                <h1 class="display-name mt-4 !text-[clamp(1.8rem,3.6vw,2.8rem)]">{{ $project->title }}</h1>

                @if ($project->description)
                    <p class="prose-editorial mt-5">{{ $project->description }}</p>
                @endif

                @if ($project->objectives)
                    <div class="mt-8 border-t border-rule pt-6">
                        <h2 class="label-mono">Objectives</h2>
                        <p class="prose-editorial mt-2 text-sm">{{ $project->objectives }}</p>
                    </div>
                @endif

                @if ($project->outcomes)
                    <div class="mt-8 border-t border-rule pt-6">
                        <h2 class="label-mono">Outcomes</h2>
                        <p class="prose-editorial mt-2 text-sm">{{ $project->outcomes }}</p>
                    </div>
                @endif
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="bento bento--ivory p-6">
                    <p class="label-mono">Project details</p>

                    <dl class="mt-4 grid gap-3 text-sm">
                        <div>
                            <dt class="text-xs text-slate">Period</dt>
                            <dd class="mt-0.5">{{ $project->period_label }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate">Status</dt>
                            <dd class="mt-0.5">{{ $project->isOngoing() ? 'Ongoing' : 'Completed' }}</dd>
                        </div>
                        @if ($project->role)
                            <div>
                                <dt class="text-xs text-slate">Role</dt>
                                <dd class="mt-0.5">{{ $project->role }}</dd>
                            </div>
                        @endif
                        @if ($project->funder)
                            <div>
                                <dt class="text-xs text-slate">Funding institution</dt>
                                <dd class="mt-0.5">{{ $project->funder }}</dd>
                            </div>
                        @endif
                        @if ($project->collaborators)
                            <div>
                                <dt class="text-xs text-slate">Collaborators</dt>
                                <dd class="mt-0.5 leading-relaxed">{{ $project->collaborators }}</dd>
                            </div>
                        @endif
                    </dl>

                    <p class="mt-6 border-t border-rule pt-4 text-xs leading-relaxed text-slate">
                        Source: {{ $project->source ?? 'Curriculum Vitae, English edition, 30 March 2025' }}.
                    </p>
                </div>

                <a href="{{ route('contact.index') }}" class="btn btn-ghost mt-4 w-full">Enquire about collaboration</a>
            </aside>
        </div>
    </section>

</x-layouts.public>
