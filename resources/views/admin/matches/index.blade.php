<x-app-layout>
    <div
        x-data="{
            showDeleteModal: false,
            deleteUrl: '',
            matchTitle: '',
            openDeleteModal(url, title) {
                this.deleteUrl = url;
                this.matchTitle = title;
                this.showDeleteModal = true;
            },
            closeDeleteModal() {
                this.showDeleteModal = false;
                this.deleteUrl = '';
                this.matchTitle = '';
            }
        }"
        @keydown.escape.window="closeDeleteModal()"
        class="mx-auto max-w-7xl space-y-8 px-4 py-12 sm:px-6 lg:px-8"
    >
        <header class="flex flex-col justify-between gap-6 border-b border-gray-200 pb-6 dark:border-emerald-900/40 lg:flex-row lg:items-end">
            <div>
                <p class="font-heading text-xs font-bold uppercase tracking-widest text-garuda-pitch dark:text-garuda-mint">SMEAN Cup 2026</p>
                <h1 class="mt-2 font-display text-4xl uppercase tracking-wide text-garuda-obsidian dark:text-gray-100 sm:text-5xl">
                    Jadwal &amp; Live Score
                </h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Buat jadwal dan perbarui skor pertandingan.</p>
            </div>
            @include('admin.partials.navigation')
        </header>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 font-sans text-sm text-emerald-800 dark:border-emerald-500/40 dark:bg-emerald-950/60 dark:text-emerald-300" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-500/40 dark:bg-red-950/60 dark:text-red-300" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $teamsPayload = $teams->map(fn ($team) => [
                'id' => (string) $team->id,
                'nama_tim' => $team->nama_tim,
                'asal_sekolah' => $team->asal_sekolah,
                'kategori' => $team->kategori ?? 'putra',
            ])->values();
        @endphp

        <section
            x-data="{
                teams: @js($teamsPayload),
                selectedCategory: @js((string) old('match_category', '')),
                homeId: @js((string) old('team_home_id', '')),
                awayId: @js((string) old('team_away_id', '')),
                init() {
                    if (!this.selectedCategory && this.homeId) {
                        const home = this.teams.find(t => t.id === this.homeId);
                        if (home) this.selectedCategory = home.kategori;
                    } else if (!this.selectedCategory && this.awayId) {
                        const away = this.teams.find(t => t.id === this.awayId);
                        if (away) this.selectedCategory = away.kategori;
                    }
                },
                get homeTeams() {
                    const cat = this.selectedCategory || (this.awayId ? (this.teams.find(t => t.id === this.awayId)?.kategori || '') : '');
                    return this.teams.filter(t => (!cat || t.kategori === cat) && t.id !== this.awayId);
                },
                get awayTeams() {
                    const cat = this.selectedCategory || (this.homeId ? (this.teams.find(t => t.id === this.homeId)?.kategori || '') : '');
                    return this.teams.filter(t => (!cat || t.kategori === cat) && t.id !== this.homeId);
                },
                onCategoryChange() {
                    if (this.selectedCategory) {
                        const home = this.teams.find(t => t.id === this.homeId);
                        if (home && home.kategori !== this.selectedCategory) this.homeId = '';
                        const away = this.teams.find(t => t.id === this.awayId);
                        if (away && away.kategori !== this.selectedCategory) this.awayId = '';
                    }
                },
                onTeamChange(side) {
                    const currentId = side === 'home' ? this.homeId : this.awayId;
                    const team = this.teams.find(t => t.id === currentId);
                    if (!team) return;
                    if (!this.selectedCategory) {
                        this.selectedCategory = team.kategori;
                    }
                    if (side === 'home' && this.awayId) {
                        const away = this.teams.find(t => t.id === this.awayId);
                        if (away && away.kategori !== team.kategori) this.awayId = '';
                    }
                    if (side === 'away' && this.homeId) {
                        const home = this.teams.find(t => t.id === this.homeId);
                        if (home && home.kategori !== team.kategori) this.homeId = '';
                    }
                }
            }"
            class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8"
        >
            <h2 class="mb-2 font-heading text-xl font-bold uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">Tambah Jadwal Pertandingan</h2>
            <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">Hanya tim yang sudah disetujui dan berada pada kategori yang sama (Putra Campuran, Putra Junior Kls 7, atau Putri) yang dapat dijadwalkan.</p>

            <form action="{{ route('admin.matches.store') }}" method="POST" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @csrf
                <div>
                    <label for="match_category" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Filter Kategori Pertandingan</label>
                    <select id="match_category" name="match_category" x-model="selectedCategory" @change="onCategoryChange()" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                        <option value="">Semua Kategori (Otomatis Sesuai Tim)</option>
                        <option value="putra">Putra Campuran</option>
                        <option value="putra_junior">Putra Junior (Kls 7)</option>
                        <option value="putri">Putri</option>
                    </select>
                </div>
                <div>
                    <label for="team_home_id" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Tim Kandang (Home)</label>
                    <select id="team_home_id" name="team_home_id" x-model="homeId" @change="onTeamChange('home')" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                        <option value="">Pilih Tim Home</option>
                        <template x-for="team in homeTeams" :key="team.id">
                            <option :value="team.id" :selected="homeId === team.id" x-text="`${team.nama_tim} (${team.asal_sekolah}) — ${team.kategori === 'putri' ? 'Putri' : (team.kategori === 'putra_junior' ? 'Putra Junior (Kls 7)' : 'Putra Campuran')}`"></option>
                        </template>
                    </select>
                    @error('team_home_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="team_away_id" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Tim Tandang (Away)</label>
                    <select id="team_away_id" name="team_away_id" x-model="awayId" @change="onTeamChange('away')" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                        <option value="">Pilih Tim Away</option>
                        <template x-for="team in awayTeams" :key="team.id">
                            <option :value="team.id" :selected="awayId === team.id" x-text="`${team.nama_tim} (${team.asal_sekolah}) — ${team.kategori === 'putri' ? 'Putri' : (team.kategori === 'putra_junior' ? 'Putra Junior (Kls 7)' : 'Putra Campuran')}`"></option>
                        </template>
                    </select>
                    @error('team_away_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="waktu_tanding" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Waktu Tanding</label>
                    <input id="waktu_tanding" type="datetime-local" name="waktu_tanding" value="{{ old('waktu_tanding') }}" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint dark:[color-scheme:dark]">
                    @error('waktu_tanding') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lapangan" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Lapangan</label>
                    <input id="lapangan" type="text" name="lapangan" value="{{ old('lapangan') }}" maxlength="255" placeholder="Contoh: Dome Garuda Hitam" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:border-garuda-mint">
                    @error('lapangan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="babak" class="mb-2 block font-heading text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300">Babak</label>
                    <select id="babak" name="babak" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                        <option value="" disabled @selected(! old('babak'))>Pilih Babak Pertandingan</option>
                        <optgroup label="Fase Grup">
                            @foreach (\App\Models\MatchModel::GROUP_STAGES as $stage)
                                <option value="{{ $stage }}" @selected(old('babak') === $stage)>{{ $stage }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Fase Gugur (Knockout)">
                            @foreach (\App\Models\MatchModel::KNOCKOUT_STAGES as $stage)
                                <option value="{{ $stage }}" @selected(old('babak') === $stage)>{{ $stage }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                    @error('babak') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-end md:col-span-2 lg:col-span-3 lg:justify-end">
                    <button type="submit" class="w-full rounded-xl bg-garuda-mint px-8 py-3 font-heading font-bold uppercase tracking-wider text-garuda-obsidian transition hover:bg-emerald-400 lg:w-auto">
                        Buat Jadwal
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-emerald-900/40 dark:bg-[#141A16] sm:p-8">
            <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-heading text-xl font-bold uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">Kontrol Live Score Pertandingan</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Gunakan tombol +/− untuk menyimpan perubahan skor tanpa memuat ulang halaman.</p>
                </div>
                <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">{{ $matches->total() }} pertandingan</span>
            </div>

            <form method="GET" action="{{ route('admin.matches.index') }}" class="mb-6 grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-emerald-900/40 dark:bg-[#0e1310]/70 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label for="match_search" class="sr-only">Cari nama tim</label>
                    <input
                        id="match_search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama tim home / away..."
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:border-garuda-mint"
                    >
                </div>
                <div>
                    <label for="match_filter_kategori" class="sr-only">Filter Kategori</label>
                    <select
                        id="match_filter_kategori"
                        name="kategori"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:focus:border-garuda-mint"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Team::KATEGORI_LIST as $key => $label)
                            <option value="{{ $key }}" @selected(request('kategori') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="match_filter_babak" class="sr-only">Filter Babak</label>
                    <select
                        id="match_filter_babak"
                        name="babak"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:focus:border-garuda-mint"
                    >
                        <option value="">Semua Babak</option>
                        @foreach (\App\Models\MatchModel::babakOptions() as $stage)
                            <option value="{{ $stage }}" @selected(request('babak') === $stage)>{{ $stage }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="match_filter_status" class="sr-only">Filter Status</label>
                    <select
                        id="match_filter_status"
                        name="status_match"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:focus:border-garuda-mint"
                    >
                        <option value="">Semua Status</option>
                        <option value="upcoming" @selected(request('status_match') === 'upcoming')>Upcoming</option>
                        <option value="live" @selected(request('status_match') === 'live')>Live</option>
                        <option value="finished" @selected(request('status_match') === 'finished')>Finished</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-garuda-mint px-4 py-2.5 font-heading text-xs font-bold uppercase tracking-wider text-garuda-obsidian transition hover:bg-emerald-400"
                    >
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'kategori', 'babak', 'status_match']) && (request('search') || request('kategori') || request('babak') || request('status_match')))
                        <a
                            href="{{ route('admin.matches.index') }}"
                            class="rounded-xl border border-gray-300 bg-white px-3 py-2.5 font-heading text-xs font-bold uppercase text-gray-600 transition hover:bg-gray-100 dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-300 dark:hover:bg-emerald-950/60"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left font-sans text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 font-heading text-xs uppercase text-gray-500 dark:border-emerald-900/40 dark:text-gray-400">
                            <th scope="col" class="px-4 py-3">Jadwal &amp; Lapangan</th>
                            <th scope="col" class="px-4 py-3">Tim Bertanding</th>
                            <th scope="col" class="px-4 py-3 text-center">Skor (Home : Away)</th>
                            <th scope="col" class="px-4 py-3">Status Match</th>
                            <th scope="col" class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-emerald-900/30">
                        @if ($matches->isEmpty())
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada jadwal pertandingan yang dibuat.</td>
                            </tr>
                        @endif
                    </tbody>
                    @foreach ($matches as $match)
                        @php
                            $homePlayersPayload = $match->homeTeam->players->map(fn ($player) => [
                                'id' => (string) $player->id,
                                'nama_lengkap' => $player->nama_lengkap,
                                'nomor_punggung' => $player->nomor_punggung,
                                'posisi' => $player->posisi,
                                'jumlah_gol' => $player->jumlah_gol,
                            ])->values();
                            $awayPlayersPayload = $match->awayTeam->players->map(fn ($player) => [
                                'id' => (string) $player->id,
                                'nama_lengkap' => $player->nama_lengkap,
                                'nomor_punggung' => $player->nomor_punggung,
                                'posisi' => $player->posisi,
                                'jumlah_gol' => $player->jumlah_gol,
                            ])->values();
                        @endphp
                        <tbody
                            x-data="{
                                showGoalPanel: @js($match->status_match === 'live'),
                                teamSide: 'home',
                                playerId: '',
                                homePlayers: @js($homePlayersPayload),
                                awayPlayers: @js($awayPlayersPayload),
                                goalFeedback: '',
                                goalPending: false,
                                get availablePlayers() {
                                    return this.teamSide === 'home' ? this.homePlayers : this.awayPlayers;
                                },
                                onSideChange() {
                                    this.playerId = '';
                                },
                                async submitGoal(event) {
                                    const form = event.target;
                                    if (!this.playerId || this.goalPending) return;
                                    this.goalPending = true;
                                    this.goalFeedback = 'Mencatat gol...';
                                    try {
                                        const formData = new FormData(form);
                                        const response = await fetch(form.action, {
                                            method: 'POST',
                                            headers: {
                                                Accept: 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').content,
                                            },
                                            body: formData,
                                        });
                                        const result = await response.json();
                                        if (!response.ok || !result.success || !result.data) {
                                            throw new Error(result.message || 'Gagal mencatat gol.');
                                        }
                                        const targetList = this.teamSide === 'home' ? this.homePlayers : this.awayPlayers;
                                        const scoredPlayer = targetList.find(p => p.id === String(result.data.player_id));
                                        if (scoredPlayer) {
                                            scoredPlayer.jumlah_gol = result.data.jumlah_gol;
                                        }
                                        const rowGroup = form.closest('[data-match-row]');
                                        if (rowGroup) {
                                            rowGroup.querySelector('[data-score-field=\'home\']').value = result.data.skor_home;
                                            rowGroup.querySelector('[data-score-field=\'away\']').value = result.data.skor_away;
                                        }
                                        this.playerId = '';
                                        this.goalFeedback = result.message;
                                    } catch (error) {
                                        this.goalFeedback = error instanceof Error ? error.message : 'Gagal mencatat gol.';
                                    } finally {
                                        this.goalPending = false;
                                    }
                                }
                            }"
                            class="divide-y divide-gray-100 border-b border-gray-200 dark:divide-emerald-900/30 dark:border-emerald-900/40"
                            data-match-row
                        >
                            <tr class="transition hover:bg-gray-50 dark:hover:bg-emerald-950/30">
                                <td class="px-4 py-4">
                                    <span class="block font-semibold text-garuda-obsidian dark:text-gray-100">{{ $match->waktu_tanding_formatted }}</span>
                                    <span class="text-xs text-gray-400">{{ $match->lapangan }} ({{ $match->babak }})</span>
                                </td>
                                <td class="px-4 py-4 font-heading text-garuda-obsidian dark:text-gray-100">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span>{{ $match->homeTeam->nama_tim }} vs {{ $match->awayTeam->nama_tim }}</span>
                                        <x-category-badge :kategori="$match->kategori" />
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <form id="match-update-{{ $match->id }}" action="{{ route('admin.matches.update', $match) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <div class="flex flex-col items-center gap-2">
                                        <div class="inline-flex items-center gap-2">
                                            <div class="inline-flex items-center gap-1">
                                                <button type="button" data-score-url="{{ route('admin.matches.updateScore', $match) }}" data-score-side="home" data-score-action="decrement" aria-label="Kurangi skor {{ $match->homeTeam->nama_tim }}" class="rounded-md border border-gray-300 px-2 py-1 font-bold text-garuda-obsidian transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-garuda-pitch disabled:opacity-50 dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:hover:bg-emerald-950/60">-</button>
                                                <input form="match-update-{{ $match->id }}" data-score-field="home" type="number" name="skor_home" value="{{ $match->skor_home }}" min="0" required aria-label="Skor {{ $match->homeTeam->nama_tim }}" class="w-14 rounded-lg border border-gray-300 bg-white py-1 text-center font-display text-lg text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                                                <button type="button" data-score-url="{{ route('admin.matches.updateScore', $match) }}" data-score-side="home" data-score-action="increment" aria-label="Tambah skor {{ $match->homeTeam->nama_tim }}" class="rounded-md bg-garuda-mint px-2 py-1 font-bold text-garuda-obsidian transition hover:bg-emerald-400 focus:outline-none focus:ring-2 focus:ring-garuda-pitch disabled:opacity-50">+</button>
                                            </div>
                                            <span class="font-bold text-gray-400">:</span>
                                            <div class="inline-flex items-center gap-1">
                                                <button type="button" data-score-url="{{ route('admin.matches.updateScore', $match) }}" data-score-side="away" data-score-action="decrement" aria-label="Kurangi skor {{ $match->awayTeam->nama_tim }}" class="rounded-md border border-gray-300 px-2 py-1 font-bold text-garuda-obsidian transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-garuda-pitch disabled:opacity-50 dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:hover:bg-emerald-950/60">-</button>
                                                <input form="match-update-{{ $match->id }}" data-score-field="away" type="number" name="skor_away" value="{{ $match->skor_away }}" min="0" required aria-label="Skor {{ $match->awayTeam->nama_tim }}" class="w-14 rounded-lg border border-gray-300 bg-white py-1 text-center font-display text-lg text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                                                <button type="button" data-score-url="{{ route('admin.matches.updateScore', $match) }}" data-score-side="away" data-score-action="increment" aria-label="Tambah skor {{ $match->awayTeam->nama_tim }}" class="rounded-md bg-garuda-mint px-2 py-1 font-bold text-garuda-obsidian transition hover:bg-emerald-400 focus:outline-none focus:ring-2 focus:ring-garuda-pitch disabled:opacity-50">+</button>
                                            </div>
                                        </div>
                                        <span class="min-h-4 text-xs text-gray-500 dark:text-gray-400" data-score-feedback role="status" aria-live="polite"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-col gap-2">
                                        <label for="status-match-{{ $match->id }}" class="sr-only">Status {{ $match->homeTeam->nama_tim }} vs {{ $match->awayTeam->nama_tim }}</label>
                                        <select id="status-match-{{ $match->id }}" form="match-update-{{ $match->id }}" name="status_match" class="rounded-lg border border-gray-300 bg-white px-2 py-2 text-xs text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                                            <option value="upcoming" @selected($match->status_match === 'upcoming')>Akan Datang</option>
                                            <option value="live" @selected($match->status_match === 'live')>Live</option>
                                            <option value="finished" @selected($match->status_match === 'finished')>FT (Selesai)</option>
                                        </select>
                                        <label for="babak-match-{{ $match->id }}" class="sr-only">Babak {{ $match->homeTeam->nama_tim }} vs {{ $match->awayTeam->nama_tim }}</label>
                                        <select id="babak-match-{{ $match->id }}" form="match-update-{{ $match->id }}" name="babak" class="rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-100 dark:focus:border-garuda-mint">
                                            <optgroup label="Fase Grup">
                                                @foreach (\App\Models\MatchModel::GROUP_STAGES as $stage)
                                                    <option value="{{ $stage }}" @selected($match->babak === $stage)>{{ $stage }}</option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="Fase Gugur">
                                                @foreach (\App\Models\MatchModel::KNOCKOUT_STAGES as $stage)
                                                    <option value="{{ $stage }}" @selected($match->babak === $stage)>{{ $stage }}</option>
                                                @endforeach
                                            </optgroup>
                                        </select>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <button form="match-update-{{ $match->id }}" type="submit" class="rounded-lg border border-garuda-gold bg-white px-4 py-2 font-heading text-xs font-bold uppercase text-garuda-obsidian transition hover:bg-amber-50 dark:bg-[#0e1310] dark:text-garuda-gold dark:hover:bg-amber-950/40">
                                            Simpan
                                        </button>
                                        <button
                                            type="button"
                                            @click="showGoalPanel = !showGoalPanel"
                                            :aria-expanded="showGoalPanel.toString()"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-heading text-xs font-bold uppercase text-garuda-pitch transition hover:bg-garuda-mint hover:text-garuda-obsidian dark:border-emerald-500/30 dark:bg-emerald-950/60 dark:text-garuda-mint dark:hover:bg-garuda-mint dark:hover:text-garuda-obsidian"
                                            title="Catat pencetak gol"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="m12 7 3 2.2-1.1 3.5h-3.8L9 9.2 12 7Zm-5.3 1.1 2.1.7M17.3 8.1l-2.1.7M8.2 16.4l1.3-3.7m6.3 3.7-1.3-3.7M9 19l.5-2.3m5 0L15 19" />
                                            </svg>
                                            <span>Gol</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="openDeleteModal('{{ route('admin.matches.destroy', $match) }}', '{{ addslashes($match->homeTeam->nama_tim) }} vs {{ addslashes($match->awayTeam->nama_tim) }} ({{ addslashes($match->lapangan) }})')"
                                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 font-heading text-xs font-bold uppercase text-red-600 transition hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:border-red-500/40 dark:bg-red-950/50 dark:text-red-300 dark:hover:bg-red-600 dark:hover:text-white"
                                            title="Hapus jadwal laga"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr x-show="showGoalPanel" x-cloak class="bg-emerald-50/40 dark:bg-[#0e1310]/80">
                                <td colspan="5" class="px-4 py-3">
                                    <form action="{{ route('admin.matches.recordGoal', $match) }}" method="POST" @submit.prevent="submitGoal($event)" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                                        @csrf
                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="inline-flex items-center gap-1.5 font-heading text-xs font-bold uppercase tracking-wider text-garuda-pitch dark:text-garuda-mint">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false">
                                                    <circle cx="12" cy="12" r="9" />
                                                    <path d="m12 7 3 2.2-1.1 3.5h-3.8L9 9.2 12 7Zm-5.3 1.1 2.1.7M17.3 8.1l-2.1.7M8.2 16.4l1.3-3.7m6.3 3.7-1.3-3.7M9 19l.5-2.3m5 0L15 19" />
                                                </svg>
                                                Catat Pencetak Gol
                                            </span>
                                            <div>
                                                <label for="goal-side-{{ $match->id }}" class="sr-only">Pilih Tim Pencetak Gol</label>
                                                <select
                                                    id="goal-side-{{ $match->id }}"
                                                    name="team_side"
                                                    x-model="teamSide"
                                                    @change="onSideChange()"
                                                    class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:focus:border-garuda-mint"
                                                >
                                                    <option value="home">Home — {{ $match->homeTeam->nama_tim }}</option>
                                                    <option value="away">Away — {{ $match->awayTeam->nama_tim }}</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="goal-player-{{ $match->id }}" class="sr-only">Pilih Pemain Pencetak Gol</label>
                                                <select
                                                    id="goal-player-{{ $match->id }}"
                                                    name="player_id"
                                                    x-model="playerId"
                                                    required
                                                    class="min-w-[220px] rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-garuda-obsidian focus:border-garuda-pitch focus:outline-none dark:border-emerald-900/50 dark:bg-[#141A16] dark:text-gray-100 dark:focus:border-garuda-mint"
                                                >
                                                    <option value="">Pilih Pemain Pencetak Gol</option>
                                                    <template x-for="player in availablePlayers" :key="player.id">
                                                        <option :value="player.id" x-text="`#${player.nomor_punggung} ${player.nama_lengkap} (${player.posisi}) — ${player.jumlah_gol} gol`"></option>
                                                    </template>
                                                </select>
                                            </div>
                                            <label class="inline-flex items-center gap-1.5 text-xs text-gray-700 dark:text-gray-300">
                                                <input type="checkbox" name="increment_score" value="1" checked class="rounded border-gray-300 text-garuda-pitch focus:ring-garuda-pitch dark:border-emerald-900/50 dark:bg-[#141A16]">
                                                <span>+1 Skor Tim</span>
                                            </label>
                                            <button
                                                type="submit"
                                                :disabled="goalPending || !playerId"
                                                class="rounded-lg bg-garuda-obsidian px-4 py-1.5 font-heading text-xs font-bold uppercase tracking-wider text-garuda-gold transition hover:bg-garuda-pitch hover:text-white disabled:cursor-not-allowed disabled:opacity-50 dark:bg-garuda-mint dark:text-garuda-obsidian dark:hover:bg-emerald-400"
                                            >
                                                Tambah Gol
                                            </button>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs">
                                            <span x-show="availablePlayers.length === 0" class="text-amber-700 dark:text-amber-300">Belum ada pemain di roster tim ini.</span>
                                            <span x-show="goalFeedback" x-text="goalFeedback" role="status" aria-live="polite" class="font-medium text-garuda-pitch dark:text-garuda-mint"></span>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    @endforeach
                </table>
            </div>

            @if ($matches->hasPages())
                <div class="mt-6 border-t border-gray-200 pt-4 dark:border-emerald-900/40">
                    {{ $matches->links() }}
                </div>
            @endif
        </section>

        <!-- Pop-up Modal Konfirmasi Hapus Jadwal Pertandingan -->
        <div
            x-show="showDeleteModal"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-garuda-obsidian/60 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-match-title"
        >
            <div
                x-show="showDeleteModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                @click.outside="closeDeleteModal()"
                class="relative w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-emerald-900/50 dark:bg-[#141A16]"
            >
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-950/70 dark:text-red-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 id="modal-match-title" class="font-heading text-lg font-bold uppercase tracking-wide text-garuda-obsidian dark:text-gray-100">
                            Hapus Jadwal Pertandingan
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                            Apakah Anda yakin ingin menghapus jadwal <span class="font-bold text-garuda-obsidian dark:text-gray-100" x-text="matchTitle"></span>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="closeDeleteModal()"
                        class="w-full sm:w-auto rounded-xl border border-gray-300 bg-white px-5 py-2.5 font-heading text-xs font-bold uppercase tracking-wider text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:border-emerald-900/50 dark:bg-[#0e1310] dark:text-gray-300 dark:hover:bg-emerald-950/60"
                    >
                        Batal
                    </button>
                    <form :action="deleteUrl" method="POST" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="w-full sm:w-auto rounded-xl bg-red-600 px-5 py-2.5 font-heading text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
    <script>
        document.addEventListener('click', async (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const button = event.target.closest('[data-score-action]');
            if (!button) {
                return;
            }

            const row = button.closest('[data-match-row]');
            const feedback = row?.querySelector('[data-score-feedback]');
            if (!row || !feedback) {
                return;
            }

            const controls = row.querySelectorAll('[data-score-action]');
            controls.forEach((control) => {
                control.disabled = true;
            });
            feedback.textContent = 'Menyimpan skor...';

            try {
                const response = await fetch(button.dataset.scoreUrl, {
                    method: 'PATCH',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        side: button.dataset.scoreSide,
                        action: button.dataset.scoreAction,
                    }),
                });
                const result = await response.json();
                if (!response.ok || !result.success || !result.data) {
                    throw new Error(result.message || 'Skor gagal diperbarui.');
                }

                row.querySelector('[data-score-field="home"]').value = result.data.skor_home;
                row.querySelector('[data-score-field="away"]').value = result.data.skor_away;
                feedback.textContent = 'Skor berhasil diperbarui.';
            } catch (error) {
                feedback.textContent = error instanceof Error ? error.message : 'Skor gagal diperbarui.';
                console.error('Gagal memperbarui skor pertandingan:', error);
            } finally {
                controls.forEach((control) => {
                    control.disabled = false;
                });
            }
        });
    </script>
@endpush
