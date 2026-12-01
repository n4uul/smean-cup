@props(['kategori' => 'putra'])

@php
    [$label, $classes] = match ($kategori) {
        'putra_junior' => ['Putra Junior · Kls 7', 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/30 dark:bg-amber-950/50 dark:text-amber-300'],
        'putri' => ['Putri', 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/30 dark:bg-rose-950/50 dark:text-rose-300'],
        default => ['Putra Campuran', 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-500/30 dark:bg-sky-950/50 dark:text-sky-300'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 font-heading text-[10px] font-bold uppercase tracking-wider {$classes}"]) }}>
    {{ $label }}
</span>
