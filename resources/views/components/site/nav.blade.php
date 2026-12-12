@props(['initials' => 'JH'])

@php
    $items = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Research', 'route' => 'research.index', 'active' => 'research.*'],
        ['label' => 'Publications', 'route' => 'publications.index', 'active' => 'publications.*'],
        ['label' => 'Projects', 'route' => 'projects.index', 'active' => 'projects.*'],
        ['label' => 'Gallery', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Teaching', 'route' => 'teaching.index', 'active' => 'teaching.*'],
        ['label' => 'Contact', 'route' => 'contact.index', 'active' => 'contact.*'],
    ];
@endphp

<nav class="site-nav" data-nav aria-label="Primary">
    <div class="site-nav__inner">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 pr-2" aria-label="Home — Dr. JunSeok Ioseph Hwang">
            <span
                class="grid size-8 place-items-center rounded-full bg-inverse font-mono text-[11px] font-medium tracking-wider text-on-inverse"
                aria-hidden="true"
            >{{ $initials }}</span>
            <span class="hidden text-sm font-medium tracking-tight sm:block">JunSeok Hwang</span>
        </a>

        <span class="mx-1 hidden h-5 w-px bg-rule lg:block" aria-hidden="true"></span>

        <ul class="hidden flex-1 items-center gap-0.5 lg:flex">
            @foreach ($items as $item)
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        class="nav-link"
                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>

        <div class="ml-auto flex items-center gap-2">
            <a href="{{ \App\Models\Profile::current()->cvUrl() }}" class="btn btn-primary hidden !min-h-9 !px-3.5 !text-[0.8rem] sm:inline-flex" download>
                <svg class="size-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 2v8m0 0 3-3m-3 3L5 7M3 13h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Download CV
            </a>

            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" aria-label="Switch to dark theme" title="Switch theme">
                <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/>
                    <path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10 1.4 1.4m0-12.8-1.4 1.4m-10 10-1.4 1.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                </svg>
            </button>

            <button
                type="button"
                class="grid size-11 place-items-center rounded-full border border-rule bg-cell/60 lg:hidden"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav"
            >
                <span class="sr-only">Menu</span>
                <svg class="size-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M2 4.5h12M2 8h12M2 11.5h12" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    <div
        id="mobile-nav"
        class="absolute inset-x-4 top-[4.4rem] rounded-2xl border border-rule bg-paper/98 p-2 shadow-lg backdrop-blur lg:hidden"
        data-nav-panel
        hidden
    >
        <ul class="grid">
            @foreach ($items as $item)
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        class="nav-link !w-full !justify-start !py-2.5"
                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
            <li class="mt-1 border-t border-rule pt-1 sm:hidden">
                <a href="{{ \App\Models\Profile::current()->cvUrl() }}" class="nav-link !w-full !justify-start !py-2.5" download>Download CV</a>
            </li>
        </ul>
    </div>
</nav>
