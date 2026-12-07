@props([
    'groupStandings' => [],
])

@php
    $categories = [
        'putra' => [
            'label' => 'Putra Campuran',
            'tabActive' => 'bg-sky-600 text-white shadow-sm',
            'badgeClass' => 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-500/40 dark:bg-sky-950/60 dark:text-sky-300',
        ],
        'putra_junior' => [
            'label' => 'Putra Junior (Kls 7)',
            'tabActive' => 'bg-amber-600 text-white shadow-sm',
            'badgeClass' => 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/40 dark:bg-amber-950/60 dark:text-amber-300',
        ],
        'putri' => [
            'label' => 'Putri',
            'tabActive' => 'bg-rose-600 text-white shadow-sm',
            'badgeClass' => 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/40 dark:bg-rose-950/60 dark:text-rose-300',
        ],
    ];
@endphp

<section
    x-data="{ activeCategory: 'putra' }"
    {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8']) }}
>
    <div class="mb-6 flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 dark:border-emerald-900/40 lg:flex-row lg:items-end">
        <div>
            <p class="font-heading text-xs font-semibold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">Fase Grup</p>
            <h2 class="mt-1 font-display text-3xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100 sm:text-4xl">
                Klasemen <span class="text-garuda-gold">Grup</span>
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Dihitung otomatis dari pertandingan grup berstatus selesai. 2 tim teratas lolos ke fase gugur.
            </p>
        </div>

        <div class="inline-flex flex-wrap self-start rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-emerald-900/40 dark:bg-[#0e1310] lg:self-auto" role="tablist" aria-label="Pilih kategori klasemen grup">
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
            $groups = $groupStandings[$key] ?? [];
        @endphp
        <div
            x-show="activeCategory === '{{ $key }}'"
            @if ($key !== 'putra') x-cloak @endif
            role="tabpanel"
            aria-label="Klasemen {{ $meta['label'] }}"
            class="space-y-6"
        >
            @if (empty($groups))
                <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-12 text-center dark:border-emerald-900/40 dark:bg-[#0e1310]">
                    <p class="font-heading text-sm font-bold uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">
                        Belum ada klasemen grup untuk kategori {{ $meta['label'] }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Klasemen akan terisi otomatis setelah pertandingan fase grup selesai dimainkan.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                    @foreach ($groups as $groupName => $rows)
                        <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-emerald-900/40 dark:bg-[#0e1310]">
                            <header class="flex items-center justify-between gap-3 border-b border-gray-100 bg-gray-50/80 px-5 py-3.5 dark:border-emerald-900/40 dark:bg-[#141A16]">
                                <h3 class="font-display text-2xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">
                                    {{ $groupName }}
                                </h3>
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-heading text-[10px] font-bold uppercase tracking-wider {{ $meta['badgeClass'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </header>

                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse text-left font-sans text-xs sm:text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-200 bg-garuda-obsidian font-heading text-[10px] uppercase tracking-wider text-garuda-white">
                                            <th scope="col" class="px-3 py-3 text-center">#</th>
                                            <th scope="col" class="px-3 py-3">Tim</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Main">M</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Menang">W</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Seri">D</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Kalah">L</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Gol Masuk">GM</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Gol Kebobolan">GK</th>
                                            <th scope="col" class="px-2.5 py-3 text-center" title="Selisih Gol">SG</th>
                                            <th scope="col" class="px-3 py-3 text-center">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-emerald-900/30">
                                        @foreach ($rows as $index => $row)
                                            @php
                                                $rank = $index + 1;
                                                $isQualifying = $rank <= 2;
                                            @endphp
                                            <tr class="transition {{ $isQualifying ? 'bg-emerald-50/60 dark:bg-emerald-950/25' : 'hover:bg-gray-50 dark:hover:bg-emerald-950/15' }}">
                                                <td class="px-3 py-3 text-center font-display text-base {{ $isQualifying ? 'border-l-4 border-l-garuda-mint text-garuda-pitch dark:text-garuda-mint' : 'text-gray-500 dark:text-gray-400' }}">
                                                    {{ $rank }}
                                                </td>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2.5">
                                                        @if ($row['logo_tim'])
                                                            <img src="{{ asset('storage/'.$row['logo_tim']) }}" alt="" class="h-7 w-7 shrink-0 rounded-full border border-gray-200 bg-white object-contain p-0.5 dark:border-emerald-900/40">
                                                        @endif
                                                        <div class="min-w-0">
                                                            <p class="truncate font-heading text-xs font-bold text-garuda-obsidian dark:text-gray-100">{{ $row['nama_tim'] }}</p>
                                                            <p class="truncate text-[11px] text-gray-500 dark:text-gray-400">{{ $row['asal_sekolah'] }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['main'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['menang'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['seri'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['kalah'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['gm'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums text-gray-700 dark:text-gray-300">{{ $row['gk'] }}</td>
                                                <td class="px-2.5 py-3 text-center tabular-nums font-semibold {{ $row['sg'] > 0 ? 'text-emerald-700 dark:text-emerald-400' : ($row['sg'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400') }}">
                                                    {{ $row['sg'] > 0 ? '+'.$row['sg'] : $row['sg'] }}
                                                </td>
                                                <td class="px-3 py-3 text-center">
                                                    <span class="inline-flex min-w-[2rem] items-center justify-center rounded-full px-2.5 py-0.5 font-display text-lg leading-none {{ $isQualifying ? 'bg-garuda-mint/25 text-garuda-pitch dark:bg-garuda-mint/20 dark:text-garuda-mint' : 'bg-gray-100 text-garuda-obsidian dark:bg-emerald-950/60 dark:text-gray-200' }}">
                                                        {{ $row['poin'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <footer class="flex items-center gap-2 border-t border-gray-100 bg-gray-50/50 px-4 py-2.5 text-[11px] text-gray-500 dark:border-emerald-900/40 dark:bg-[#141A16] dark:text-gray-400">
                                <span class="h-2.5 w-2.5 rounded-sm bg-garuda-mint" aria-hidden="true"></span>
                                <span>Zona lolos fase gugur (Peringkat 1 &amp; 2)</span>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
</section>
