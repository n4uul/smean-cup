@props([
    'knockoutBrackets' => [],
])

@php
    $categories = [
        'putra' => [
            'label' => 'Putra Campuran',
            'tabActive' => 'bg-sky-600 text-white shadow-sm',
        ],
        'putra_junior' => [
            'label' => 'Putra Junior (Kls 7)',
            'tabActive' => 'bg-amber-600 text-white shadow-sm',
        ],
        'putri' => [
            'label' => 'Putri',
            'tabActive' => 'bg-rose-600 text-white shadow-sm',
        ],
    ];
@endphp

<section
    x-data="{ activeCategory: 'putra' }"
    {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8']) }}
>
    <div class="mb-6 flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 dark:border-emerald-900/40 lg:flex-row lg:items-end">
        <div>
            <p class="font-heading text-xs font-semibold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">Fase Gugur</p>
            <h2 class="mt-1 font-display text-3xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100 sm:text-4xl">
                Bagan <span class="text-garuda-gold">Knockout</span>
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Visualisasi bagan pertandingan fase gugur menuju tahta juara SMEAN Cup 2026.
            </p>
        </div>

        <div class="inline-flex flex-wrap self-start rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-emerald-900/40 dark:bg-[#0e1310] lg:self-auto" role="tablist" aria-label="Pilih kategori bagan gugur">
            @foreach ($categories as $key => $meta)
                <button
                    type="button"
                    role="tab"
                    @click="activeCategory = '{{ $key }}'"
                    :aria-selected="(activeCategory === '{{ $key }}').toString()"
                    :class="activeCategory === '{{ $key }}' ? '{{ $meta['tabActive'] }}' : 'text-gray-600 hover:text-garuda-obsidian dark:text-gray-400 dark:hover:text-gray-100'"
                    class="rounded-lg px-3.5 py-1.5 font-heading text-xs font-bold uppercase tracking-wide transition"
                >
                    {{ $meta['label'] }}
                </button>
            @endforeach
        </div>
    </div>

    @foreach ($categories as $key => $meta)
        @php
            $bracket = $knockoutBrackets[$key] ?? ['has_matches' => false, 'stages' => []];
            $stages = $bracket['stages'] ?? [];
            $has16 = ! empty($stages['16 Besar']);
            $hasQuarter = ! empty($stages['Perempat Final']);
            $hasSemi = ! empty($stages['Semifinal']);
            $hasThird = ! empty($stages['Perebutan Juara 3']);
            $hasFinal = ! empty($stages['Final']);

            $columns = [];
            if ($has16) {
                $columns[] = ['title' => '16 Besar', 'matches' => $stages['16 Besar'], 'isFinalCol' => false];
            }
            if ($hasQuarter || $has16) {
                $columns[] = ['title' => 'Perempat Final', 'matches' => $stages['Perempat Final'] ?? [], 'isFinalCol' => false];
            }
            if ($hasSemi || $hasQuarter || $has16) {
                $columns[] = ['title' => 'Semifinal', 'matches' => $stages['Semifinal'] ?? [], 'isFinalCol' => false];
            }
            if ($hasFinal || $hasThird || $hasSemi || $hasQuarter || $has16) {
                $columns[] = [
                    'title' => 'Final',
                    'matches' => $stages['Final'] ?? [],
                    'thirdPlaceMatches' => $stages['Perebutan Juara 3'] ?? [],
                    'isFinalCol' => true,
                ];
            }
        @endphp

        <div
            x-show="activeCategory === '{{ $key }}'"
            @if ($key !== 'putra') x-cloak @endif
            role="tabpanel"
            aria-label="Bagan Gugur {{ $meta['label'] }}"
        >
            @if (! ($bracket['has_matches'] ?? false))
                <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-12 text-center dark:border-emerald-900/40 dark:bg-[#0e1310]">
                    <p class="font-heading text-sm font-bold uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">
                        Bagan fase gugur akan tampil setelah jadwal babak gugur dibuat panitia.
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Kategori {{ $meta['label'] }} belum memiliki pertandingan fase gugur.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto pb-2">
                    <div class="grid min-w-[720px] grid-flow-col auto-cols-fr gap-8">
                        @foreach ($columns as $colIndex => $col)
                            @php
                                $isLastColumn = $colIndex === count($columns) - 1;
                            @endphp
                            <div class="flex flex-col">
                                <div class="mb-4 flex items-center justify-between rounded-xl bg-garuda-obsidian px-4 py-2.5 text-garuda-white dark:border dark:border-emerald-900/40 dark:bg-[#0e1310]">
                                    <span class="font-heading text-xs font-bold uppercase tracking-wider {{ $col['isFinalCol'] ? 'text-garuda-gold' : 'text-garuda-mint' }}">
                                        {{ $col['title'] }}
                                    </span>
                                    <span class="text-[11px] text-gray-300">{{ count($col['matches']) }} laga</span>
                                </div>

                                <div class="flex flex-1 flex-col justify-around gap-5">
                                    @forelse ($col['matches'] as $match)
                                        @php
                                            $homeWon = $match['winner'] === 'home';
                                            $awayWon = $match['winner'] === 'away';
                                            $statusBadge = match ($match['status_match']) {
                                                'live' => ['LIVE', 'bg-red-100 text-red-700 dark:bg-red-950/70 dark:text-red-300'],
                                                'finished' => ['FT', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300'],
                                                default => ['AKAN DATANG', 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300'],
                                            };
                                        @endphp
                                        <div class="relative">
                                            <article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:border-garuda-pitch dark:border-emerald-900/40 dark:bg-[#0e1310] dark:hover:border-garuda-mint/60">
                                                <div class="flex items-center justify-between gap-2 border-b border-gray-100 bg-gray-50/80 px-3.5 py-2 text-[10px] dark:border-emerald-900/40 dark:bg-[#141A16]">
                                                    <span class="truncate font-semibold text-gray-500 dark:text-gray-400">{{ $match['waktu_tanding_formatted'] }}</span>
                                                    <span class="shrink-0 rounded-full px-2 py-0.5 font-heading font-bold uppercase {{ $statusBadge[1] }}">
                                                        {{ $statusBadge[0] }}
                                                    </span>
                                                </div>

                                                <div class="divide-y divide-gray-100 dark:divide-emerald-900/30">
                                                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 {{ $homeWon ? 'bg-emerald-50/70 dark:bg-emerald-950/30' : '' }}">
                                                        <div class="min-w-0">
                                                            <p class="truncate font-heading text-xs font-bold {{ $homeWon ? 'text-garuda-pitch dark:text-garuda-mint' : 'text-garuda-obsidian dark:text-gray-100' }}">
                                                                {{ $match['home_name'] }}
                                                            </p>
                                                            @if ($match['home_school'])
                                                                <p class="truncate text-[10px] text-gray-500 dark:text-gray-400">{{ $match['home_school'] }}</p>
                                                            @endif
                                                        </div>
                                                        <span class="inline-flex min-w-[1.75rem] items-center justify-center rounded-md px-2 py-0.5 font-display text-lg leading-none {{ $homeWon ? 'bg-garuda-mint text-garuda-obsidian' : 'bg-gray-100 text-garuda-obsidian dark:bg-[#141A16] dark:text-gray-200' }}">
                                                            {{ $match['skor_home'] }}
                                                        </span>
                                                    </div>

                                                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 {{ $awayWon ? 'bg-emerald-50/70 dark:bg-emerald-950/30' : '' }}">
                                                        <div class="min-w-0">
                                                            <p class="truncate font-heading text-xs font-bold {{ $awayWon ? 'text-garuda-pitch dark:text-garuda-mint' : 'text-garuda-obsidian dark:text-gray-100' }}">
                                                                {{ $match['away_name'] }}
                                                            </p>
                                                            @if ($match['away_school'])
                                                                <p class="truncate text-[10px] text-gray-500 dark:text-gray-400">{{ $match['away_school'] }}</p>
                                                            @endif
                                                        </div>
                                                        <span class="inline-flex min-w-[1.75rem] items-center justify-center rounded-md px-2 py-0.5 font-display text-lg leading-none {{ $awayWon ? 'bg-garuda-mint text-garuda-obsidian' : 'bg-gray-100 text-garuda-obsidian dark:bg-[#141A16] dark:text-gray-200' }}">
                                                            {{ $match['skor_away'] }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </article>

                                            @if (! $isLastColumn)
                                                <div class="pointer-events-none absolute top-1/2 -right-8 hidden h-px w-8 bg-gray-300 dark:bg-emerald-800/70 lg:block" aria-hidden="true"></div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="rounded-xl border border-dashed border-gray-200 px-4 py-6 text-center text-xs text-gray-400 dark:border-emerald-900/40">
                                            Menunggu hasil babak sebelumnya
                                        </div>
                                    @endforelse

                                    @if (! empty($col['thirdPlaceMatches']))
                                        <div class="mt-2 border-t border-dashed border-gray-200 pt-4 dark:border-emerald-900/40">
                                            <p class="mb-2 font-heading text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">
                                                Perebutan Juara 3
                                            </p>
                                            <div class="space-y-3">
                                                @foreach ($col['thirdPlaceMatches'] as $match)
                                                    @php
                                                        $homeWon = $match['winner'] === 'home';
                                                        $awayWon = $match['winner'] === 'away';
                                                    @endphp
                                                    <article class="overflow-hidden rounded-xl border border-amber-200/80 bg-white shadow-sm dark:border-amber-500/30 dark:bg-[#0e1310]">
                                                        <div class="flex items-center justify-between gap-2 border-b border-gray-100 bg-amber-50/70 px-3.5 py-1.5 text-[10px] dark:border-emerald-900/40 dark:bg-amber-950/20">
                                                            <span class="truncate font-semibold text-amber-800 dark:text-amber-300">{{ $match['waktu_tanding_formatted'] }}</span>
                                                            <span class="font-heading font-bold uppercase text-amber-700 dark:text-amber-300">Juara 3</span>
                                                        </div>
                                                        <div class="divide-y divide-gray-100 dark:divide-emerald-900/30">
                                                            <div class="flex items-center justify-between gap-2 px-3.5 py-2 {{ $homeWon ? 'bg-emerald-50/60 dark:bg-emerald-950/30' : '' }}">
                                                                <span class="truncate font-heading text-xs font-bold {{ $homeWon ? 'text-garuda-pitch dark:text-garuda-mint' : 'text-garuda-obsidian dark:text-gray-100' }}">{{ $match['home_name'] }}</span>
                                                                <span class="inline-flex min-w-[1.75rem] items-center justify-center rounded-md bg-gray-100 px-2 py-0.5 font-display text-lg leading-none text-garuda-obsidian dark:bg-[#141A16] dark:text-gray-200">{{ $match['skor_home'] }}</span>
                                                            </div>
                                                            <div class="flex items-center justify-between gap-2 px-3.5 py-2 {{ $awayWon ? 'bg-emerald-50/60 dark:bg-emerald-950/30' : '' }}">
                                                                <span class="truncate font-heading text-xs font-bold {{ $awayWon ? 'text-garuda-pitch dark:text-garuda-mint' : 'text-garuda-obsidian dark:text-gray-100' }}">{{ $match['away_name'] }}</span>
                                                                <span class="inline-flex min-w-[1.75rem] items-center justify-center rounded-md bg-gray-100 px-2 py-0.5 font-display text-lg leading-none text-garuda-obsidian dark:bg-[#141A16] dark:text-gray-200">{{ $match['skor_away'] }}</span>
                                                            </div>
                                                        </div>
                                                    </article>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</section>
