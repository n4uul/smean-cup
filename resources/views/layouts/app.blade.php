<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMEAN Cup 2026 — SMKN 1 Garut')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="blueprint-grid-background flex min-h-screen flex-col font-sans text-garuda-obsidian antialiased transition-colors duration-200 selection:bg-garuda-mint selection:text-garuda-obsidian dark:text-gray-100">
    <canvas id="blueprint-grid-canvas" class="blueprint-grid-canvas" aria-hidden="true"></canvas>

    <nav
        x-data="{
            open: false,
            isDark: document.documentElement.classList.contains('dark'),
            toggleTheme() {
                this.isDark = !this.isDark;
                document.documentElement.classList.toggle('dark', this.isDark);
                localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                window.dispatchEvent(new CustomEvent('theme-changed'));
            }
        }"
        class="sticky top-0 z-50 border-b border-gray-200 bg-white/95 backdrop-blur transition-colors duration-200 dark:border-emerald-950/60 dark:bg-[#111613]/95 dark:text-gray-100"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">
                <a href="{{ route('home') }}" aria-label="SMEAN Cup 2026 — Beranda" class="inline-flex items-center dark:rounded-xl dark:bg-white/10 dark:px-2.5 dark:py-1">
                    <img src="{{ asset('images/banner-smean-cup.png') }}" alt="SMEAN Cup 2026" class="h-auto w-44 object-contain sm:w-52">
                </a>

                <div class="hidden items-center gap-6 font-heading text-xs font-semibold uppercase tracking-wide md:flex">
                    <a href="{{ route('home') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Beranda</a>
                    <a href="{{ route('public.schedule') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Jadwal &amp; Live Score</a>
                    <a href="{{ route('public.rules') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Regulasi</a>

                    @guest
                        <div class="flex items-center gap-3 border-l border-gray-200 pl-5 dark:border-emerald-900/50">
                            <a href="{{ route('login') }}" class="px-3 py-2 transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Masuk</a>
                            <a href="{{ route('register') }}" class="rounded-lg bg-garuda-mint px-5 py-2.5 text-garuda-obsidian transition hover:bg-emerald-400">
                                Daftar Tim
                            </a>
                        </div>
                    @else
                        <div class="flex items-center gap-4 border-l border-gray-200 pl-5 dark:border-emerald-900/50">
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Overview Panitia</a>
                                <a href="{{ route('admin.teams.index') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Verifikasi Tim</a>
                                <a href="{{ route('admin.matches.index') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Jadwal &amp; Live Score</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="transition hover:text-garuda-pitch dark:hover:text-garuda-mint">Dashboard Tim</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-md border border-gray-300 px-3 py-1.5 text-xs text-gray-600 transition hover:border-garuda-pitch hover:text-garuda-pitch dark:border-emerald-800/60 dark:text-gray-300 dark:hover:border-garuda-mint dark:hover:text-garuda-mint">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endguest

                    <button
                        type="button"
                        @click="toggleTheme()"
                        :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        :title="isDark ? 'Mode Terang' : 'Mode Gelap'"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-garuda-obsidian transition hover:border-garuda-pitch hover:text-garuda-pitch dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-garuda-gold dark:hover:border-garuda-mint dark:hover:text-garuda-mint"
                    >
                        <svg x-show="isDark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.02 6.36l-.7-.7M6.34 6.34l-.7-.7m12.02 0l-.7.7M6.34 17.66l-.7.7M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="!isDark" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    <button
                        type="button"
                        @click="toggleTheme()"
                        :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-gray-300 text-garuda-obsidian transition hover:bg-gray-50 dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-garuda-gold dark:hover:bg-emerald-950/60"
                    >
                        <svg x-show="isDark" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.02 6.36l-.7-.7M6.34 6.34l-.7-.7m12.02 0l-.7.7M6.34 17.66l-.7.7M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="!isDark" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 p-2 text-garuda-obsidian transition hover:bg-gray-50 dark:border-emerald-900/50 dark:text-gray-100 dark:hover:bg-emerald-950/60"
                    >
                        <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-cloak x-transition class="border-t border-gray-200 bg-white px-4 pb-4 pt-3 dark:border-emerald-950/60 dark:bg-[#111613] md:hidden">
            <div class="flex flex-col gap-2 font-heading text-xs font-semibold uppercase tracking-wide">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Beranda</a>
                <a href="{{ route('public.schedule') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Jadwal &amp; Live Score</a>
                <a href="{{ route('public.rules') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Regulasi</a>
                @guest
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-garuda-mint px-3 py-2 text-center text-garuda-obsidian">Daftar Tim</a>
                @else
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Overview Panitia</a>
                        <a href="{{ route('admin.teams.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Verifikasi Tim</a>
                        <a href="{{ route('admin.matches.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Jadwal &amp; Live Score</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 hover:bg-gray-50 dark:hover:bg-emerald-950/50">Dashboard Tim</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-emerald-950/50">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    @isset($header)
        <header class="border-b border-gray-200 bg-white px-4 py-6 transition-colors duration-200 dark:border-emerald-950/60 dark:bg-[#111613]/95 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl font-heading text-garuda-obsidian dark:text-gray-100">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="flex-grow">
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>

    <footer class="mt-12 border-t border-gray-200 bg-white py-7 transition-colors duration-200 dark:border-emerald-950/60 dark:bg-[#111613]/95">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center sm:px-6 md:flex-row md:text-left lg:px-8">
            <a href="{{ route('home') }}" aria-label="SMEAN Cup — Beranda" class="inline-flex items-center dark:rounded-xl dark:bg-white/10 dark:px-2.5 dark:py-1">
                <img src="{{ asset('images/banner-smean-cup.png') }}" alt="SMEAN Cup 2026" class="h-auto w-36 object-contain">
            </a>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }} <strong class="text-garuda-obsidian dark:text-gray-100">SMEAN Cup — SMKN 1 Garut</strong>. All rights reserved.
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
