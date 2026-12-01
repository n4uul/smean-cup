<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun — SMEAN Cup 2026')</title>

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
</head>
<body
    x-data="{
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('theme-changed'));
        }
    }"
    class="blueprint-grid-background flex min-h-screen flex-col font-sans text-garuda-obsidian antialiased transition-colors duration-200 dark:text-gray-100"
>
    <header class="border-b border-gray-200 bg-white/95 backdrop-blur transition-colors duration-200 dark:border-emerald-950/60 dark:bg-[#111613]/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="SMEAN Cup — Beranda" class="inline-flex items-center dark:rounded-xl dark:bg-white/10 dark:px-2.5 dark:py-1">
                <img src="{{ asset('images/banner-smean-cup.png') }}" alt="SMEAN Cup 2026" class="h-auto w-44 object-contain sm:w-52">
            </a>
            <div class="flex items-center gap-3">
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
                <a href="{{ route('home') }}" class="font-heading text-xs font-semibold uppercase tracking-wide text-gray-600 transition hover:text-garuda-pitch dark:text-gray-300 dark:hover:text-garuda-mint">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg overflow-hidden rounded-3xl border border-[#315635] bg-garuda-pitch p-6 text-garuda-white shadow-sm dark:border-emerald-900/50 dark:bg-[#141A16] sm:p-9">
            <div class="mb-8">
                <p class="font-heading text-xs font-semibold uppercase tracking-[0.18em] text-garuda-mint">SMKN 1 Garut</p>
                <h1 class="mt-2 font-display text-4xl uppercase leading-none text-garuda-white">SMEAN Cup 2026</h1>
            </div>

            {{ $slot }}
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-gray-500 dark:text-gray-400">
        &copy; {{ date('Y') }} SMEAN Cup — SMKN 1 Garut
    </footer>
</body>
</html>
