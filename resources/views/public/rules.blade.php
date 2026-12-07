@extends('layouts.app')

@section('title', 'Regulasi & Panduan — SMEAN Cup 2026')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-gray-200 bg-white dark:border-emerald-900/40 dark:bg-[#111613]">
        <div class="absolute -right-20 -top-24 -z-10 h-80 w-80 rounded-full border-[32px] border-garuda-gold/10"></div>
        <div class="absolute -bottom-28 -left-20 -z-10 h-72 w-72 rounded-full border-[24px] border-garuda-pitch/10 dark:border-garuda-mint/10"></div>
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="max-w-3xl">
                <p class="font-heading text-xs font-bold uppercase tracking-[0.25em] text-garuda-pitch dark:text-garuda-mint">Panduan Peserta · Garuda Cup Series</p>
                <h1 class="mt-3 font-display text-5xl uppercase leading-none tracking-wide text-garuda-obsidian dark:text-gray-100 sm:text-7xl">
                    Regulasi <span class="text-garuda-gold">&amp; Panduan</span>
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-gray-600 dark:text-gray-300">
                    Kenali kategori, persyaratan, dan gambaran sistem pertandingan SMEAN Cup 2026 sebelum mendaftarkan tim.
                    Informasi teknis final akan disampaikan panitia pada technical meeting.
                </p>
                <a href="{{ route('dashboard') }}" class="mt-7 inline-flex items-center rounded-xl bg-garuda-pitch px-5 py-3 font-heading text-xs font-bold uppercase tracking-wider text-white transition hover:bg-garuda-obsidian dark:bg-garuda-mint dark:text-garuda-obsidian dark:hover:bg-emerald-400">
                    Daftar / Kelola Tim
                </a>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <section aria-labelledby="categories-heading">
            <div class="mb-5">
                <p class="font-heading text-xs font-bold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">01 · Divisi</p>
                <h2 id="categories-heading" class="mt-1 font-display text-3xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">Kategori Pertandingan</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['number' => '01', 'name' => 'Putra Campuran', 'detail' => 'Kategori putra sesuai ketentuan komposisi peserta yang ditetapkan panitia.'],
                    ['number' => '02', 'name' => 'Putra Junior Kelas 7', 'detail' => 'Divisi khusus peserta putra yang memenuhi ketentuan kelas 7.'],
                    ['number' => '03', 'name' => 'Putri', 'detail' => 'Kategori pertandingan khusus tim putri.'],
                ] as $category)
                    <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16]">
                        <span class="font-display text-4xl text-garuda-gold">{{ $category['number'] }}</span>
                        <h3 class="mt-2 font-heading text-lg font-bold uppercase text-garuda-obsidian dark:text-gray-100">{{ $category['name'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-400">{{ $category['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-2">
            <section aria-labelledby="registration-heading" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8">
                <p class="font-heading text-xs font-bold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">02 · Administrasi</p>
                <h2 id="registration-heading" class="mt-1 font-display text-3xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">Syarat Pendaftaran</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-400">Siapkan data peserta dan dokumen berikut untuk proses pemeriksaan panitia:</p>
                <ul class="mt-5 space-y-3">
                    @foreach (['Data NISN setiap pemain', 'Kartu pelajar yang masih berlaku', 'Surat rekomendasi dari sekolah', 'Bukti pembayaran / transfer biaya pendaftaran'] as $requirement)
                        <li class="flex gap-3 text-sm text-gray-700 dark:text-gray-300">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-garuda-mint/20 font-bold text-garuda-pitch dark:text-garuda-mint" aria-hidden="true">✓</span>
                            <span>{{ $requirement }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-5 rounded-xl border border-garuda-gold/30 bg-garuda-gold/10 p-4 text-xs leading-5 text-gray-700 dark:text-gray-300">
                    Unggah berkas persyaratan dan bukti pembayaran melalui dashboard tim. Format berkas yang diterima: PDF, JPG, atau PNG (maksimal 5 MB per file).
                </p>
            </section>

            <section aria-labelledby="match-heading" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8">
                <p class="font-heading text-xs font-bold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">03 · Lapangan</p>
                <h2 id="match-heading" class="mt-1 font-display text-3xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">Pertandingan</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <h3 class="font-heading text-sm font-bold uppercase text-garuda-obsidian dark:text-gray-100">Peraturan Dasar Futsal</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-600 dark:text-gray-400">Pertandingan mengikuti Laws of the Game futsal yang berlaku. Setiap tim bermain dengan lima pemain di lapangan termasuk penjaga gawang; pergantian pemain mengikuti prosedur futsal dan keputusan wasit di lapangan wajib dihormati.</p>
                    </div>
                    <div>
                        <h3 class="font-heading text-sm font-bold uppercase text-garuda-obsidian dark:text-gray-100">Sistem Pertandingan</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-600 dark:text-gray-400">Kompetisi direncanakan menggunakan fase grup yang dilanjutkan fase gugur. Jadwal, durasi pertandingan, penentuan peringkat, dan ketentuan hasil imbang akan dijelaskan pada technical meeting.</p>
                    </div>
                    <div>
                        <h3 class="font-heading text-sm font-bold uppercase text-garuda-obsidian dark:text-gray-100">Akumulasi Kartu</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-600 dark:text-gray-400">Kartu dan sanksi disiplin dicatat oleh panitia. Ketentuan jumlah akumulasi yang berakibat larangan bermain serta penghapusan akumulasi akan diumumkan pada technical meeting sebelum turnamen dimulai.</p>
                    </div>
                </div>
            </section>
        </div>

        <section aria-labelledby="venue-heading" class="overflow-hidden rounded-2xl border border-emerald-900/40 bg-garuda-pitch shadow-lg dark:bg-[#0e1310]">
            <div class="grid gap-0 md:grid-cols-[1.4fr_1fr]">
                <div class="p-6 sm:p-8">
                    <p class="font-heading text-xs font-bold uppercase tracking-widest text-garuda-mint">04 · Lokasi &amp; Informasi</p>
                    <h2 id="venue-heading" class="mt-1 font-display text-3xl uppercase tracking-wide text-white">Venue Turnamen</h2>
                    <p class="mt-4 font-heading text-lg font-bold text-garuda-gold">Dome Garuda Hitam</p>
                    <p class="mt-1 text-sm text-gray-300">SMKN 1 Garut</p>
                    <p class="mt-5 max-w-xl text-sm leading-6 text-gray-300">Peserta diharapkan hadir sesuai jadwal pemanggilan tim dan menjaga kebersihan serta ketertiban area venue.</p>
                </div>
                <div class="border-t border-white/10 bg-black/10 p-6 sm:p-8 md:border-l md:border-t-0">
                    <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-white">Kontak Panitia</h3>
                    <p class="mt-2 text-sm leading-6 text-gray-300">Perlu bantuan tentang pendaftaran atau regulasi? Hubungi panitia melalui WhatsApp.</p>
                    <a href="https://wa.me/?text=Halo%20Panitia%20SMEAN%20Cup%202026%2C%20saya%20ingin%20bertanya%20tentang%20turnamen." target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center rounded-xl bg-garuda-mint px-5 py-3 font-heading text-xs font-bold uppercase tracking-wider text-garuda-obsidian transition hover:bg-emerald-400">
                        Hubungi Panitia via WhatsApp
                    </a>
                    <p class="mt-3 text-xs text-gray-400">Nomor resmi panitia dapat ditambahkan pada tautan WhatsApp ini.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
