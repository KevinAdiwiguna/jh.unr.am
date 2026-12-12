@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme-fixed>{{-- Administration stays light regardless of the public theme. --}}
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $title ? $title.' — Administration' : 'Administration' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <noscript>
            <style>
                @media (max-width: 1023px) {
                    .admin-sidebar {
                        position: static;
                        width: 100%;
                        max-width: none;
                        transform: none;
                    }

                    .admin-nav-toggle,
                    .admin-backdrop {
                        display: none;
                    }
                }
            </style>
        </noscript>
    </head>
    <body class="admin-body">
        @php
            $groups = [
                'Overview' => [
                    ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ],
                'Content' => [
                    ['Publications', 'admin.publications.index', 'admin.publications.*'],
                    ['Projects', 'admin.projects.index', 'admin.projects.*'],
                    ['Research areas', 'admin.research-areas.index', 'admin.research-areas.*'],
                    ['Courses', 'admin.courses.index', 'admin.courses.*'],
                    ['Supervisions', 'admin.supervisions.index', 'admin.supervisions.*'],
                    ['Books', 'admin.books.index', 'admin.books.*'],
                    ['Awards', 'admin.awards.index', 'admin.awards.*'],
                    ['Activities', 'admin.activities.index', 'admin.activities.*'],
                    ['Gallery albums', 'admin.gallery-albums.index', 'admin.gallery-albums.*'],
                    ['Photographs', 'admin.gallery-items.index', 'admin.gallery-items.*'],
                ],
                'Academic record' => [
                    ['Profile', 'admin.profile.edit', 'admin.profile.*'],
                    ['Degrees', 'admin.degrees.index', 'admin.degrees.*'],
                    ['Appointments', 'admin.appointments.index', 'admin.appointments.*'],
                ],
                'Operations' => [
                    ['Messages', 'admin.messages.index', 'admin.messages.*'],
                    ['Media library', 'admin.media.index', 'admin.media.*'],
                    ['Settings', 'admin.settings.edit', 'admin.settings.*'],
                ],
            ];

            $initials = collect(explode(' ', (string) auth()->user()?->name))
                ->filter()
                ->map(fn (string $part) => mb_substr($part, 0, 1))
                ->take(2)
                ->implode('');
        @endphp

        <div class="admin-shell">
            <aside class="admin-sidebar" id="admin-sidebar" data-admin-sidebar aria-label="Administration navigation">
                <div class="admin-brand">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-full bg-ink font-mono text-[11px] tracking-wider text-paper">JH</span>
                        <span>
                            <span class="block text-sm font-medium tracking-tight">Content administration</span>
                            <span class="mt-0.5 block font-mono text-[0.6rem] uppercase tracking-[0.14em] text-slate">JunSeok Hwang</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        class="admin-sidebar-close lg:hidden"
                        data-admin-close
                        aria-label="Close navigation"
                    >
                        <svg class="size-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="m3.5 3.5 9 9m0-9-9 9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <nav class="admin-nav" aria-label="Sections">
                    @foreach ($groups as $label => $links)
                        <div class="admin-nav__group">
                            <p class="admin-nav__label">{{ $label }}</p>

                            @foreach ($links as [$name, $route, $pattern])
                                <a
                                    href="{{ route($route) }}"
                                    @class(['admin-nav-link', 'is-active' => request()->routeIs($pattern)])
                                    @if (request()->routeIs($pattern)) aria-current="page" @endif
                                >
                                    <span>{{ $name }}</span>
                                    <span class="admin-nav-link__mark" aria-hidden="true"></span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </nav>

                <div class="admin-sidebar__footer">
                    <a href="{{ route('home') }}" class="admin-sidebar__site">
                        <span>View public site</span>
                        <svg class="size-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4 12 12 4M6 4h6v6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>

                    <div class="admin-account">
                        <span class="admin-account__avatar" aria-hidden="true">{{ $initials ?: 'JH' }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-medium">{{ auth()->user()?->name }}</p>
                            <p class="truncate text-[0.68rem] text-slate">{{ auth()->user()?->email }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="admin-signout">Sign out</button>
                    </form>
                </div>
            </aside>

            <button type="button" class="admin-backdrop" data-admin-backdrop aria-label="Close navigation" tabindex="-1"></button>

            <div class="admin-main">
                <header class="admin-topbar">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            class="admin-nav-toggle lg:hidden"
                            data-admin-toggle
                            aria-expanded="false"
                            aria-controls="admin-sidebar"
                            aria-label="Open navigation"
                        >
                            <svg class="size-4.5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </button>

                        <div class="min-w-0">
                            <p class="admin-topbar__eyebrow">Administration</p>
                            <h1 class="admin-topbar__title">{{ $title ?? 'Dashboard' }}</h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('home') }}" class="admin-topbar__link hidden sm:inline-flex">
                            View site
                        </a>
                        <span class="admin-topbar__divider hidden sm:block" aria-hidden="true"></span>
                        <span class="admin-topbar__account">{{ auth()->user()?->email }}</span>
                    </div>
                </header>

                <main class="admin-content" id="main">
                    @if (session('status'))
                        <div class="alert--success admin-flash" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
