<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Roster Resmi — {{ $team->nama_tim }} | SMEAN Cup 2026</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            .print-sheet {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 py-8 text-gray-900 antialiased">
    <div class="no-print mx-auto mb-6 flex max-w-4xl items-center justify-between px-4">
        <a href="{{ route('admin.teams.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 transition hover:bg-gray-50">
            &larr; Kembali ke Verifikasi Tim
        </a>
        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-emerald-800"
        >
            Cetak Roster
        </button>
    </div>

    <main class="print-sheet mx-auto max-w-4xl rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
        <header class="flex flex-col justify-between gap-4 border-b-2 border-gray-900 pb-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">SMEAN Cup 2026 — Lembar Verifikasi Meja Pertandingan</p>
                <h1 class="mt-1 text-3xl font-extrabold uppercase tracking-tight text-gray-900">{{ $team->nama_tim }}</h1>
                <p class="mt-1 text-sm font-medium text-gray-600">
                    {{ $team->asal_sekolah }} &bull; Kategori:
                    <strong>{{ \App\Models\Team::KATEGORI_LIST[$team->kategori ?? 'putra'] ?? ($team->kategori ?? 'putra') }}</strong>
                </p>
            </div>
            <div class="text-left text-xs text-gray-600 sm:text-right">
                <p>Pelatih / Official: <strong class="text-gray-900">{{ $team->nama_pelatih }}</strong></p>
                <p class="mt-1">No. WhatsApp: <strong class="text-gray-900">{{ $team->no_wa }}</strong></p>
                <p class="mt-1">Status Tim: <strong class="uppercase text-gray-900">{{ $team->status_verifikasi }}</strong></p>
            </div>
        </header>

        <section class="mt-6">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800">Daftar Pemain Terdaftar ({{ $team->players->count() }} / {{ \App\Models\Team::MAX_PLAYERS }} Pemain)</h2>
                <span class="text-xs text-gray-500">Dicetak: {{ now()->format('d/m/Y H:i') }}</span>
            </div>

            <table class="w-full border-collapse border border-gray-300 text-left text-sm">
                <thead>
                    <tr class="bg-gray-100 text-xs font-bold uppercase text-gray-700">
                        <th class="border border-gray-300 px-3 py-2.5 text-center w-12">No</th>
                        <th class="border border-gray-300 px-3 py-2.5 text-center w-24">No. Punggung</th>
                        <th class="border border-gray-300 px-3 py-2.5">Nama Lengkap Pemain</th>
                        <th class="border border-gray-300 px-3 py-2.5 w-28">Posisi</th>
                        <th class="border border-gray-300 px-3 py-2.5 w-36">NISN</th>
                        <th class="border border-gray-300 px-3 py-2.5 text-center w-28">Ceklis Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($team->players as $index => $player)
                        <tr>
                            <td class="border border-gray-300 px-3 py-2.5 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-300 px-3 py-2.5 text-center font-bold">#{{ $player->nomor_punggung }}</td>
                            <td class="border border-gray-300 px-3 py-2.5 font-semibold">{{ $player->nama_lengkap }}</td>
                            <td class="border border-gray-300 px-3 py-2.5 uppercase text-xs">{{ $player->posisi }}</td>
                            <td class="border border-gray-300 px-3 py-2.5 font-mono text-xs">{{ $player->nisn ?: '-' }}</td>
                            <td class="border border-gray-300 px-3 py-2.5 text-center">
                                <span class="inline-block h-4 w-4 rounded border border-gray-500"></span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-gray-300 px-4 py-8 text-center text-sm text-gray-500">
                                Belum ada pemain yang didaftarkan pada tim ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <footer class="mt-10 grid grid-cols-2 gap-8 pt-6 text-center text-xs text-gray-600">
            <div>
                <p>Pelatih / Official Tim</p>
                <div class="mt-14 border-t border-gray-400 pt-1 font-semibold text-gray-900">{{ $team->nama_pelatih }}</div>
            </div>
            <div>
                <p>Panitia Meja Pertandingan</p>
                <div class="mt-14 border-t border-gray-400 pt-1 font-semibold text-gray-900">SMEAN Cup 2026</div>
            </div>
        </footer>
    </main>
</body>
</html>
