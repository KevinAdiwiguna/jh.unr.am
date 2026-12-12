@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
])

@php
    use App\Models\Setting;

    $siteName = config('site.name');
    $pageTitle = $title ? $title.' — '.$siteName : Setting::get('meta_title', $siteName);
    $metaDescription = $description ?? Setting::get('meta_description', config('site.description'));
    $canonical = url()->current();
    $ogImage = $image ?? Setting::get('og_image');
    $person = App\Models\Profile::current();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="view-transition" content="same-origin">
        <meta name="color-scheme" content="light dark">

        <script>
            (() => {
                try {
                    const stored = localStorage.getItem('theme');
                    const dark = stored
                        ? stored === 'dark'
                        : window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (dark) {
                        document.documentElement.classList.add('dark');
                    }
                } catch (error) {
                    /* Storage unavailable — fall back to the light theme. */
                }
            })();
        </script>

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}">
        <link rel="canonical" href="{{ $canonical }}">

        <meta property="og:site_name" content="{{ $siteName }}">
        <meta property="og:type" content="{{ $type }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}">
        <meta property="og:url" content="{{ $canonical }}">
        @if ($ogImage)
            <meta property="og:image" content="{{ \Illuminate\Support\Str::startsWith($ogImage, 'http') ? $ogImage : asset('storage/'.$ogImage) }}">
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 200) }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @if ($person->isPublished())
            <script type="application/ld+json">
                {{ Js::from([
                    '@context' => 'https://schema.org',
                    '@type' => 'Person',
                    'name' => $person->name,
                    'jobTitle' => $person->title,
                    'email' => $person->email ? 'mailto:'.$person->email : null,
                    'url' => route('home'),
                    'affiliation' => $person->institution ? [
                        '@type' => 'Organization',
                        'name' => $person->institution,
                    ] : null,
                    'description' => \Illuminate\Support\Str::limit(strip_tags((string) $person->bio_short), 300),
                ]) }}
            </script>
        @endif

        @stack('head')
    </head>
    <body class="min-h-screen bg-paper text-ink antialiased">
        <a href="#main" class="skip-link">Skip to content</a>

        <x-site.nav />

        <main id="main">
            {{ $slot }}
        </main>

        <x-site.footer />

        <div class="drawer-shell" data-drawer data-open="false" inert>
            <div class="drawer-backdrop" data-drawer-backdrop></div>
            <aside
                class="drawer-panel"
                data-drawer-panel
                role="dialog"
                aria-modal="true"
                aria-label="Publication details"
            ></aside>
        </div>

        <p class="sr-only" role="status" aria-live="polite" data-copy-status></p>

        @stack('scripts')
    </body>
</html>
