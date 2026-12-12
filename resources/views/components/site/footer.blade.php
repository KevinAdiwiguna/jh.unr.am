@php
    use App\Models\Setting;
@endphp

<footer class="mt-24 border-t border-rule/80 bg-ivory/50">
    <div class="shell py-14">
        <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <p class="text-[1.35rem] leading-tight tracking-[-0.02em] font-medium">Dr. JunSeok Ioseph Hwang</p>
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate">
                    Technology Management, Economics, and Policy Program, College of Engineering, Seoul National University.
                </p>
                <p class="mt-6">
                    <a href="mailto:{{ $profile->email ?? config('site.email') }}" class="link-inline text-sm">
                        {{ $profile->email ?? config('site.email') }}
                    </a>
                </p>
            </div>

            <nav aria-label="Footer">
                <p class="label-mono">Sections</p>
                <ul class="mt-4 grid gap-2 text-sm">
                    @foreach (config('site.navigation') as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="text-slate transition-colors hover:text-ink">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('supervision') }}" class="text-slate transition-colors hover:text-ink">Supervision</a>
                    </li>
                </ul>
            </nav>

            <div>
                <p class="label-mono">Documents</p>
                <ul class="mt-4 grid gap-2 text-sm">
                    <li>
                        <a href="{{ \App\Models\Profile::current()->cvUrl() }}" class="text-slate transition-colors hover:text-ink" download>
                            Curriculum vitae (PDF)
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('sitemap') }}" class="text-slate transition-colors hover:text-ink">Sitemap</a>
                    </li>
                </ul>

                <p class="mt-6 text-xs leading-relaxed text-slate">
                    {{ Setting::get('footer_note', 'Content is maintained through the site administration panel. Source documents and verification dates are recorded for every academic record.') }}
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-rule pt-5 text-xs text-slate sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} JunSeok Ioseph Hwang. All rights reserved.</p>
            <p class="font-mono tracking-wide">Seoul, Republic of Korea</p>
        </div>
    </div>
</footer>
