@props(['title' => 'Sign in'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" data-theme-fixed>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $title }} — {{ config('site.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper text-ink antialiased">
        <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-inverse p-12 text-on-inverse lg:flex xl:p-16">
                <div class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-full border border-on-inverse/20 font-mono text-[11px] tracking-wider">
                        JH
                    </span>
                    <p class="font-mono text-[0.66rem] uppercase tracking-[0.16em] text-on-inverse-muted">
                        Content administration
                    </p>
                </div>

                <div class="max-w-xl">
                    <p class="font-mono text-[0.66rem] uppercase tracking-[0.16em] text-on-inverse-muted">
                        Dr. JunSeok Ioseph Hwang
                    </p>
                    <h1 class="mt-5 text-[clamp(2.1rem,3.2vw,3rem)] leading-[1.04] tracking-[-0.035em] font-medium">
                        A public academic record, edited with care.
                    </h1>
                    <p class="mt-6 max-w-md text-[0.95rem] leading-relaxed text-on-inverse-muted">
                        Publications, projects, and institutional records are published only after verification.
                        Sign in to continue the editorial workflow.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-on-inverse/15 pt-6">
                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-on-inverse-muted">
                        Seoul National University
                    </p>
                    <a href="{{ route('home') }}" class="text-sm text-on-inverse underline decoration-on-inverse/30 underline-offset-4 transition-colors hover:decoration-on-inverse">
                        View the public site
                    </a>
                </div>
            </aside>

            <main class="flex items-center justify-center px-5 py-12 sm:px-8">
                <div class="w-full max-w-[21rem]">
                    <div class="flex items-center gap-2.5 lg:hidden">
                        <span class="grid size-8 place-items-center rounded-full bg-inverse font-mono text-[11px] tracking-wider text-on-inverse">
                            JH
                        </span>
                        <p class="font-mono text-[0.62rem] uppercase tracking-[0.14em] text-slate">
                            Content administration
                        </p>
                    </div>

                    <p class="mt-10 font-mono text-[0.64rem] uppercase tracking-[0.16em] text-slate lg:mt-0">
                        Restricted access
                    </p>
                    <h1 class="mt-3 text-[1.65rem] leading-tight tracking-[-0.03em] font-medium">Sign in</h1>
                    <p class="mt-2 text-sm leading-relaxed text-slate">
                        Use the administrator account for this site. Public pages do not require an account.
                    </p>

                    {{ $slot }}

                    <p class="mt-8 border-t border-rule pt-5 text-xs leading-relaxed text-slate">
                        Access is limited to site administrators. If you have lost your credentials, contact the site
                        owner to have them reset on the server.
                    </p>

                    <p class="mt-4 text-xs">
                        <a href="{{ route('home') }}" class="text-slate underline underline-offset-4 transition-colors hover:text-ink lg:hidden">
                            &larr; Back to the public site
                        </a>
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
