@extends('layouts.app')

@section('title', 'SMEAN Cup 2026 — SMKN 1 Garut')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <section class="hero-mesh-background relative isolate overflow-hidden rounded-[2.5rem] border border-white/15 shadow-xl shadow-black/25">
            <!-- Decorative geometric background pattern (ITB-style soft motifs) -->
            <div class="pointer-events-none absolute inset-0 z-0 opacity-15" aria-hidden="true">
                <svg class="h-full w-full" viewBox="0 0 1200 600" fill="none" preserveAspectRatio="none">
                    <!-- Subtle abstract geometric shapes -->
                    <path d="M120 80 L160 40 L200 80 L160 120 Z" stroke="#EAF5E8" stroke-width="2" />
                    <circle cx="160" cy="80" r="16" stroke="#F1C40F" stroke-width="1.5" />
                    <path d="M480 60 C480 90, 520 90, 520 120" stroke="#EAF5E8" stroke-width="2" />
                    <path d="M820 100 Q860 60, 900 100 T980 100" stroke="#2ECC71" stroke-width="2" />
                    <rect x="750" y="50" width="40" height="40" rx="8" stroke="#EAF5E8" stroke-width="1.5" />
                    <path d="M60 260 L90 230 L120 260" stroke="#F1C40F" stroke-width="2" />
                </svg>
            </div>

            <!-- Ground Skyline & Futsal Court Elements (Anchors the mascot to the container floor) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 z-0 h-28 sm:h-36 lg:h-44" aria-hidden="true">
                <svg class="h-full w-full" viewBox="0 0 1440 180" preserveAspectRatio="none" fill="none">
                    <!-- Ground baseline -->
                    <path d="M0 178 H1440" stroke="#EAF5E8" stroke-opacity="0.3" stroke-width="3" />

                    <!-- Stylized architectural & futsal arena outlines (harmonious Garuda colors) -->
                    <!-- Left Section: School & Arena Silhouette -->
                    <path d="M20 178 V135 H65 V115 H95 V135 H140 V178" stroke="#F1C40F" stroke-opacity="0.65" stroke-width="2.5" fill="rgba(241, 196, 15, 0.08)" />
                    <path d="M155 178 V145 H185 V125 H210 V145 H240 V178" stroke="#2ECC71" stroke-opacity="0.6" stroke-width="2.5" fill="rgba(46, 204, 113, 0.08)" />
                    <path d="M260 178 V150 H300 V130 H330 V178" stroke="#EAF5E8" stroke-opacity="0.4" stroke-width="2" />

                    <!-- Center Section: Futsal Center Court Line & Penalty Box Arc -->
                    <path d="M420 178 V140 H740 V178" stroke="#EAF5E8" stroke-opacity="0.35" stroke-width="2.5" />
                    <circle cx="580" cy="178" r="38" stroke="#F1C40F" stroke-opacity="0.5" stroke-width="2" />
                    <path d="M540 178 V155 H620 V178" stroke="#2ECC71" stroke-opacity="0.6" stroke-width="2" fill="rgba(46, 204, 113, 0.06)" />

                    <!-- Right Section: Arena Gate & Grandstand behind Mascot -->
                    <path d="M880 178 V142 H930 V122 H970 V142 H1020 V178" stroke="#2ECC71" stroke-opacity="0.4" stroke-width="2" />
                    <path d="M1040 178 V130 H1090 V110 H1130 V130 H1180 V178" stroke="#F1C40F" stroke-opacity="0.45" stroke-width="2" />
                    <path d="M1200 178 V148 H1240 V128 H1280 V148 H1340 V178" stroke="#EAF5E8" stroke-opacity="0.35" stroke-width="2" />
                    <path d="M1360 178 V138 H1410 V178" stroke="#2ECC71" stroke-opacity="0.4" stroke-width="2" />
                </svg>
            </div>

            <!-- Hero Main Grid -->
            <div class="relative z-10 grid grid-cols-1 items-end gap-6 px-6 pt-10 pb-0 sm:px-10 sm:pt-12 md:min-h-[460px] md:grid-cols-12 md:px-10 md:pt-12 md:pb-0 lg:min-h-[540px] lg:px-14 lg:pt-14 lg:pb-0">
                <!-- Left Column: Copywriting & Actions -->
                <div class="relative z-10 space-y-6 pb-4 text-center md:col-span-7 md:pb-12 md:text-left lg:pb-14">
                    <!-- Top Pill Badge (ITB-style Date & Category) -->
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/25 px-4 py-2">
                        <svg class="h-4 w-4 text-[#FACC15]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3v4M8 3v4M3 10h18" />
                        </svg>
                        <span class="font-heading text-xs font-bold uppercase tracking-wider text-[#FACC15]">
                            2026 Series · SMP/MTs Sederajat Se-Jawa Barat
                        </span>
                    </div>

                    <!-- Main Bold Headline -->
                    <h1 class="font-display text-5xl uppercase leading-[0.92] tracking-wide text-white sm:text-6xl md:text-7xl">
                        Buktikan Nyali,<br>
                        <span class="text-[#FACC15]">Rebut Tahta Juara!</span>
                    </h1>

                    <!-- Subtitle / Context -->
                    <div class="space-y-1">
                        <p class="font-heading text-sm font-semibold text-emerald-300 sm:text-base">
                            SMEAN Cup 2026 Futsal Championship
                        </p>
                        <p class="mx-auto max-w-xl text-sm leading-relaxed text-white/90 sm:text-base lg:mx-0">
                            Dome Garuda Hitam — Sasana Olahraga SMKN 1 Garut, Jawa Barat.<br class="hidden sm:inline">
                            Ajang futsal paling bergengsi untuk talenta muda terbaik.
                        </p>
                    </div>

                    <!-- CTA Action Buttons (ITB-style Pill Buttons with Diagonal Arrow) -->
                    <div class="flex flex-col items-center justify-center gap-3 pt-2 sm:flex-row lg:justify-start">
                        @guest
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#FACC15] px-8 py-3.5 font-heading text-xs font-extrabold uppercase tracking-wider text-[#061b0d] shadow-md shadow-black/20 transition-all hover:bg-yellow-300 hover:shadow-lg sm:w-auto"
                            >
                                <span>Daftar Tim Sekarang</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                                    <path d="M7 17 17 7M7 7h10v10" />
                                </svg>
                            </a>
                        @else
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#FACC15] px-8 py-3.5 font-heading text-xs font-extrabold uppercase tracking-wider text-[#061b0d] shadow-md shadow-black/20 transition-all hover:bg-yellow-300 hover:shadow-lg sm:w-auto"
                            >
                                <span>Dashboard Tim</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                                    <path d="M7 17 17 7M7 7h10v10" />
                                </svg>
                            </a>
                        @endguest

                        <a
                            href="{{ route('public.schedule') }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/45 bg-black/20 px-8 py-3.5 font-heading text-xs font-bold uppercase tracking-wider text-white transition-all hover:bg-white hover:text-[#061b0d] sm:w-auto"
                        >
                            <span>Jadwal &amp; Live Score</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>
                    </div>

                    <!-- Quick Metrics Counter (Subtle Matte Bar) -->
                    <div class="mx-auto grid max-w-lg grid-cols-3 gap-4 border-t border-white/15 pt-6 text-center [text-shadow:0_2px_10px_rgba(0,0,0,0.55)] md:mx-0 md:text-left md:[text-shadow:none]">
                        <div>
                            <span class="block font-display text-3xl text-[#FACC15]">{{ $teams->count() }}</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-100/80">Tim Terdaftar</span>
                        </div>
                        <div>
                            <span class="block font-display text-3xl text-white">64+ TIM</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-100/80">Target Kuota</span>
                        </div>
                        <div>
                            <span class="block font-display text-3xl text-white">DOME GARUDA HITAM</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-100/80">Venue SMKN 1</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Mascot Gatam (Crop & bleed baseline anchor, ITB Open House style) -->
                <div class="pointer-events-none relative z-0 mt-2 -mb-10 flex items-end justify-center md:absolute md:mt-0 md:mb-0 md:-bottom-20 md:-right-8 md:justify-end lg:-bottom-28 lg:-right-16 xl:-bottom-36 xl:-right-10">
                    <img
                        src="{{ asset('images/mascot-gatam.png') }}"
                        alt="Maskot Resmi Gatam SMEAN Cup SMKN 1 Garut"
                        class="relative z-10 h-[230px] w-auto max-w-none object-contain object-bottom drop-shadow-[0_20px_25px_rgba(0,0,0,0.35)] sm:h-[260px] md:h-[400px] lg:h-[520px] xl:h-[600px]"
                    >
                </div>
            </div>
        </section>

        <!-- Countdown Kick-Off Section -->
        <section
            aria-label="Hitung Mundur Kick-Off SMEAN Cup"
            x-data="{
                target: new Date('2027-03-25T08:00:00+07:00').getTime(),
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                live: false,
                timer: null,
                init() {
                    this.update(false);
                    if (!this.live) {
                        this.scheduleNextTick();
                    }
                },
                destroy() {
                    if (this.timer) {
                        clearTimeout(this.timer);
                        this.timer = null;
                    }
                },
                scheduleNextTick() {
                    const delay = 1000 - (Date.now() % 1000) + 15;
                    this.timer = setTimeout(() => {
                        this.update(true);
                        if (!this.live) {
                            this.scheduleNextTick();
                        }
                    }, delay);
                },
                animateTick() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        return;
                    }
                    this.$refs.secNum?.animate(
                        [
                            { opacity: 0.35, transform: 'translateY(12px) rotateX(-55deg) scale(0.92)' },
                            { opacity: 1, transform: 'translateY(0) rotateX(0deg) scale(1)' },
                        ],
                        { duration: 280, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                    );
                    this.$refs.secCard?.animate(
                        [
                            { borderColor: 'rgba(250, 204, 21, 0.65)', transform: 'scale(1.025)' },
                            { borderColor: 'rgba(52, 211, 153, 0.28)', transform: 'scale(1)' },
                        ],
                        { duration: 320, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                    );
                    this.$refs.secBar?.animate(
                        [
                            { transform: 'scaleX(0)' },
                            { transform: 'scaleX(1)' },
                        ],
                        { duration: 980, easing: 'linear' }
                    );
                    this.$refs.secDot?.animate(
                        [
                            { opacity: 1, transform: 'scale(1.35)' },
                            { opacity: 0.35, transform: 'scale(0.8)' },
                            { opacity: 1, transform: 'scale(1)' },
                        ],
                        { duration: 420, easing: 'ease-out' }
                    );
                },
                update(animate = true) {
                    const diff = this.target - Date.now();
                    if (diff <= 0) {
                        this.live = true;
                        this.days = '00';
                        this.hours = '00';
                        this.minutes = '00';
                        this.seconds = '00';
                        if (this.timer) {
                            clearTimeout(this.timer);
                            this.timer = null;
                        }
                        return;
                    }
                    const nextSeconds = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');
                    const changed = nextSeconds !== this.seconds;
                    this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                    this.hours = String(Math.floor((diff / 3600000) % 24)).padStart(2, '0');
                    this.minutes = String(Math.floor((diff / 60000) % 60)).padStart(2, '0');
                    this.seconds = nextSeconds;
                    if (animate && changed) {
                        this.animateTick();
                    }
                }
            }"
            class="countdown-bg relative mt-8 overflow-hidden rounded-[2rem] border border-emerald-500/25 shadow-xl shadow-black/15 dark:border-emerald-400/20 dark:shadow-black/45"
        >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-black/75 via-black/55 to-black/40" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-col gap-6 px-6 py-7 sm:px-10 sm:py-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/25 bg-black/35 px-3.5 py-1.5">
                        <span class="tick-dot inline-block h-2 w-2 rounded-full bg-[#2ECC71]" aria-hidden="true"></span>
                        <span class="font-heading text-[11px] font-bold uppercase tracking-wider text-[#FACC15]">
                            ROAD TO KICK-OFF · 25 MARET 2027 · DOME GARUDA HITAM
                        </span>
                    </div>
                    <h2 class="font-display text-3xl uppercase tracking-wide text-white sm:text-4xl">
                        Hitung Mundur Kick-Off
                    </h2>
                    <p class="text-xs text-emerald-100/80 sm:text-sm">
                        08:00 WIB — Pembukaan Resmi Turnamen Futsal SMEAN Cup
                    </p>
                </div>

                <div x-show="!live" class="grid grid-cols-4 gap-2.5 sm:gap-4">
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-white/15 bg-black/45 px-3 py-3.5 backdrop-blur-sm sm:min-w-[88px] sm:px-5 sm:py-4">
                        <span x-text="days" class="font-display text-3xl leading-none tabular-nums text-white sm:text-5xl">00</span>
                        <span class="mt-1.5 font-heading text-[10px] font-bold uppercase tracking-widest text-emerald-200/80 sm:text-[11px]">HARI</span>
                    </div>

                    <div class="flex flex-col items-center justify-center rounded-2xl border border-white/15 bg-black/45 px-3 py-3.5 backdrop-blur-sm sm:min-w-[88px] sm:px-5 sm:py-4">
                        <span x-text="hours" class="font-display text-3xl leading-none tabular-nums text-white sm:text-5xl">00</span>
                        <span class="mt-1.5 font-heading text-[10px] font-bold uppercase tracking-widest text-emerald-200/80 sm:text-[11px]">JAM</span>
                    </div>

                    <div class="flex flex-col items-center justify-center rounded-2xl border border-white/15 bg-black/45 px-3 py-3.5 backdrop-blur-sm sm:min-w-[88px] sm:px-5 sm:py-4">
                        <span x-text="minutes" class="font-display text-3xl leading-none tabular-nums text-white sm:text-5xl">00</span>
                        <span class="mt-1.5 font-heading text-[10px] font-bold uppercase tracking-widest text-emerald-200/80 sm:text-[11px]">MENIT</span>
                    </div>

                    <div
                        x-ref="secCard"
                        class="relative flex flex-col items-center justify-center overflow-hidden rounded-2xl border border-emerald-400/30 bg-black/50 px-3 py-3.5 backdrop-blur-sm [perspective:500px] sm:min-w-[88px] sm:px-5 sm:py-4"
                    >
                        <span
                            x-ref="secNum"
                            x-text="seconds"
                            class="inline-block font-display text-3xl leading-none tabular-nums text-[#FACC15] sm:text-5xl"
                        >00</span>
                        <span class="mt-1.5 inline-flex items-center gap-1.5 font-heading text-[10px] font-bold uppercase tracking-widest text-[#FACC15]/90 sm:text-[11px]">
                            <span x-ref="secDot" class="inline-block h-1.5 w-1.5 rounded-full bg-[#FACC15]" aria-hidden="true"></span>
                            DETIK
                        </span>
                        <span
                            x-ref="secBar"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[2px] w-full origin-left bg-gradient-to-r from-[#2ECC71] to-[#FACC15]"
                            aria-hidden="true"
                        ></span>
                    </div>
                </div>

                <div
                    x-show="live"
                    x-cloak
                    class="inline-flex items-center justify-center gap-3 rounded-2xl border border-[#FACC15]/40 bg-black/50 px-6 py-4 backdrop-blur-sm"
                >
                    <span class="tick-dot inline-block h-2.5 w-2.5 rounded-full bg-[#2ECC71]" aria-hidden="true"></span>
                    <span class="font-display text-2xl uppercase tracking-wider text-[#FACC15] sm:text-3xl">
                        TURNAMEN SEDANG BERLANGSUNG!
                    </span>
                </div>
            </div>
        </section>

        <div class="mt-8 space-y-8">
            @php
                $matchCategoryCounts = [
                    'putra' => $matches->filter(fn ($m) => ($m->homeTeam?->kategori ?? 'putra') === 'putra')->count(),
                    'putra_junior' => $matches->filter(fn ($m) => ($m->homeTeam?->kategori ?? 'putra') === 'putra_junior')->count(),
                    'putri' => $matches->filter(fn ($m) => ($m->homeTeam?->kategori ?? 'putra') === 'putri')->count(),
                ];
                $teamCategoryCounts = [
                    'putra' => $teams->where('kategori', 'putra')->count(),
                    'putra_junior' => $teams->where('kategori', 'putra_junior')->count(),
                    'putri' => $teams->where('kategori', 'putri')->count(),
                ];
            @endphp

            <section
                id="matches"
                x-data="{ category: 'all', counts: @js($matchCategoryCounts) }"
                class="scroll-mt-24 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8"
            >
                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-heading text-xs font-semibold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">Match Center</p>
                        <h2 class="mt-1 font-display text-3xl uppercase text-garuda-obsidian dark:text-gray-100 sm:text-4xl">Jadwal &amp; Live Score</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex flex-wrap rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-emerald-900/40 dark:bg-[#0e1310]" role="group" aria-label="Filter kategori jadwal pertandingan">
                            <button
                                type="button"
                                @click="category = 'all'"
                                :aria-pressed="(category === 'all').toString()"
                                :class="category === 'all' ? 'bg-garuda-obsidian text-white shadow-sm dark:bg-garuda-mint dark:text-garuda-obsidian' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                                class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                            >
                                Semua
                            </button>
                            <button
                                type="button"
                                @click="category = 'putra'"
                                :aria-pressed="(category === 'putra').toString()"
                                :class="category === 'putra' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                                class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                            >
                                Putra Campuran
                            </button>
                            <button
                                type="button"
                                @click="category = 'putra_junior'"
                                :aria-pressed="(category === 'putra_junior').toString()"
                                :class="category === 'putra_junior' ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                                class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                            >
                                Putra Junior
                            </button>
                            <button
                                type="button"
                                @click="category = 'putri'"
                                :aria-pressed="(category === 'putri').toString()"
                                :class="category === 'putri' ? 'bg-rose-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                                class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                            >
                                Putri
                            </button>
                        </div>
                        <a href="{{ route('public.schedule') }}" class="font-heading text-xs font-bold uppercase tracking-wide text-garuda-pitch hover:underline dark:text-garuda-mint">
                            Semua pertandingan
                        </a>
                        <a href="{{ route('public.schedule', ['tab' => 'standings']) }}" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 font-heading text-[11px] font-bold uppercase tracking-wide text-garuda-obsidian transition hover:border-garuda-pitch hover:text-garuda-pitch dark:border-emerald-900/40 dark:bg-[#0e1310] dark:text-gray-200 dark:hover:border-garuda-mint dark:hover:text-garuda-mint">
                            Klasemen Grup
                        </a>
                        <a href="{{ route('public.schedule', ['tab' => 'bracket']) }}" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 font-heading text-[11px] font-bold uppercase tracking-wide text-garuda-obsidian transition hover:border-garuda-pitch hover:text-garuda-pitch dark:border-emerald-900/40 dark:bg-[#0e1310] dark:text-gray-200 dark:hover:border-garuda-mint dark:hover:text-garuda-mint">
                            Bagan Gugur
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2" id="matches-list">
                    @forelse ($matches as $match)
                        @php
                            $matchCategory = $match->homeTeam?->kategori ?? 'putra';
                        @endphp
                        <article
                            x-show="category === 'all' || category === '{{ $matchCategory }}'"
                            class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-emerald-900/40 dark:bg-[#0e1310]"
                            data-match-id="{{ $match->id }}"
                            data-status="{{ $match->status_match }}"
                            data-category="{{ $matchCategory }}"
                        >
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span data-match-status class="rounded-full bg-garuda-mint px-3 py-1 text-xs font-bold uppercase text-garuda-obsidian">{{ $match->status_match }}</span>
                                    <x-category-badge :kategori="$matchCategory" />
                                </div>
                                <span class="text-right text-xs text-gray-500 dark:text-gray-400">{{ $match->babak }} <span aria-hidden="true">·</span> {{ $match->lapangan }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-center">
                                <span class="w-5/12 font-heading text-sm font-bold text-garuda-obsidian dark:text-gray-100">{{ $match->homeTeam->nama_tim }}</span>
                                <span data-match-score class="w-2/12 whitespace-nowrap font-display text-2xl text-garuda-pitch dark:text-garuda-gold">{{ $match->skor_home }} - {{ $match->skor_away }}</span>
                                <span class="w-5/12 font-heading text-sm font-bold text-garuda-obsidian dark:text-gray-100">{{ $match->awayTeam->nama_tim }}</span>
                            </div>
                            <p class="mt-4 text-center text-xs text-gray-500 dark:text-gray-400">{{ $match->waktu_tanding_formatted }}</p>
                        </article>
                    @empty
                        <p class="col-span-full py-8 text-center text-sm text-gray-500 dark:text-gray-400">Jadwal pertandingan akan segera diumumkan.</p>
                    @endforelse

                    @if ($matches->isNotEmpty())
                        <p x-show="category !== 'all' && counts[category] === 0" x-cloak class="col-span-full py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            Belum ada jadwal pertandingan untuk kategori <span class="font-semibold" x-text="({ putra: 'Putra Campuran', putra_junior: 'Putra Junior (Kls 7)', putri: 'Putri' })[category] || category"></span>.
                        </p>
                    @endif
                </div>
                <p id="score-update-status" class="mt-3 min-h-5 text-center text-xs text-gray-500 dark:text-gray-400" role="status" aria-live="polite"></p>
            </section>

            <x-top-scorer-board
                :top-scorers-putra="$topScorersPutra"
                :top-scorers-putri="$topScorersPutri"
                id="top-scorer"
            />

            <section
                x-data="{ category: 'all', counts: @js($teamCategoryCounts) }"
                class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8"
            >
                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-heading text-xs font-semibold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">Peserta</p>
                        <h2 class="mt-1 font-display text-3xl uppercase text-garuda-obsidian dark:text-gray-100 sm:text-4xl">Tim Terverifikasi</h2>
                    </div>
                    <div class="inline-flex flex-wrap self-start rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-emerald-900/40 dark:bg-[#0e1310] sm:self-auto" role="group" aria-label="Filter kategori tim terverifikasi">
                        <button
                            type="button"
                            @click="category = 'all'"
                            :aria-pressed="(category === 'all').toString()"
                            :class="category === 'all' ? 'bg-garuda-obsidian text-white shadow-sm dark:bg-garuda-mint dark:text-garuda-obsidian' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                            class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="category = 'putra'"
                            :aria-pressed="(category === 'putra').toString()"
                            :class="category === 'putra' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                            class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                        >
                            Putra Campuran
                        </button>
                        <button
                            type="button"
                            @click="category = 'putra_junior'"
                            :aria-pressed="(category === 'putra_junior').toString()"
                            :class="category === 'putra_junior' ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                            class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                        >
                            Putra Junior
                        </button>
                        <button
                            type="button"
                            @click="category = 'putri'"
                            :aria-pressed="(category === 'putri').toString()"
                            :class="category === 'putri' ? 'bg-rose-600 text-white shadow-sm' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                            class="rounded-lg px-3 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                        >
                            Putri
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                    @forelse ($teams as $team)
                        @php
                            $teamCategory = $team->kategori ?? 'putra';
                        @endphp
                        <article
                            x-show="category === 'all' || category === '{{ $teamCategory }}'"
                            data-team-category="{{ $teamCategory }}"
                            class="rounded-xl border border-gray-200 bg-white p-4 text-center dark:border-emerald-900/40 dark:bg-[#0e1310]"
                        >
                            @if ($team->logo_tim)
                                <img src="{{ asset('storage/'.$team->logo_tim) }}" alt="Logo {{ $team->nama_tim }}" class="mx-auto mb-3 h-16 w-16 rounded-full border border-gray-200 object-cover dark:border-emerald-900/50">
                            @else
                                <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 font-heading text-xs font-bold text-garuda-pitch dark:bg-emerald-950/60 dark:text-garuda-mint">TIM</div>
                            @endif
                            <h3 class="font-heading text-sm font-bold text-garuda-obsidian dark:text-gray-100">{{ $team->nama_tim }}</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $team->asal_sekolah }}</p>
                            <x-category-badge :kategori="$teamCategory" class="mt-2.5" />
                        </article>
                    @empty
                        <p class="col-span-full py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada tim yang disetujui.</p>
                    @endforelse

                    @if ($teams->isNotEmpty())
                        <p x-show="category !== 'all' && counts[category] === 0" x-cloak class="col-span-full py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            Belum ada tim terverifikasi pada kategori <span class="font-semibold" x-text="({ putra: 'Putra Campuran', putra_junior: 'Putra Junior (Kls 7)', putri: 'Putri' })[category] || category"></span>.
                        </p>
                    @endif
                </div>
            </section>

            <x-top-scorer-board
                :top-scorers-putra="$topScorersPutra"
                :top-scorers-putra-junior="$topScorersPutraJunior"
                :top-scorers-putri="$topScorersPutri"
            />
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const scoreUpdateStatus = document.getElementById('score-update-status');

        async function refreshLiveScores() {
            try {
                const response = await fetch('{{ url('/api/live-scores') }}', {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                if (!response.ok) {
                    throw new Error(`Request failed (${response.status})`);
                }

                const result = await response.json();
                if (!result.success || !Array.isArray(result.data)) {
                    throw new Error('Respons API live score tidak valid');
                }

                for (const match of result.data) {
                    const card = document.querySelector(`[data-match-id="${match.id}"]`);
                    if (!card) {
                        continue;
                    }

                    card.dataset.status = match.status_match;
                    card.querySelector('[data-match-status]').textContent = match.status_match.toUpperCase();
                    card.querySelector('[data-match-score]').textContent = `${match.skor_home} - ${match.skor_away}`;
                }

                scoreUpdateStatus.textContent = `Skor diperbarui ${new Date().toLocaleTimeString()}`;
            } catch (error) {
                scoreUpdateStatus.textContent = 'Pembaruan skor gagal dimuat. Coba lagi sebentar.';
                console.error('Gagal memperbarui live score:', error);
            }
        }

        refreshLiveScores();
        window.setInterval(refreshLiveScores, 15000);
    </script>
@endpush
