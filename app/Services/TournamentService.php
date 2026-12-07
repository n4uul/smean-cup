<?php

namespace App\Services;

use App\Models\MatchModel;
use App\Models\Team;

class TournamentService
{
    /**
     * Hitung klasemen fase grup otomatis per kategori dari pertandingan yang sudah selesai.
     *
     * @return array<string, array<string, list<array<string, mixed>>>>
     */
    public function getGroupStandings(): array
    {
        $standings = array_fill_keys(array_keys(Team::KATEGORI_LIST), []);

        $matches = MatchModel::query()
            ->with([
                'homeTeam:id,nama_tim,asal_sekolah,kategori,logo_tim',
                'awayTeam:id,nama_tim,asal_sekolah,kategori,logo_tim',
            ])
            ->where('status_match', 'finished')
            ->whereIn('babak', MatchModel::GROUP_STAGES)
            ->orderBy('waktu_tanding')
            ->get();

        foreach ($matches as $match) {
            if (! $match->homeTeam || ! $match->awayTeam) {
                continue;
            }

            $kategori = $match->homeTeam->kategori ?? Team::KATEGORI_PUTRA;
            if (! array_key_exists($kategori, $standings)) {
                continue;
            }

            $groupName = $match->babak;
            $standings[$kategori][$groupName] ??= [];

            $this->ensureTeamRow($standings[$kategori][$groupName], $match->homeTeam);
            $this->ensureTeamRow($standings[$kategori][$groupName], $match->awayTeam);

            $homeId = $match->homeTeam->id;
            $awayId = $match->awayTeam->id;
            $homeGoals = (int) $match->skor_home;
            $awayGoals = (int) $match->skor_away;

            $standings[$kategori][$groupName][$homeId]['main'] += 1;
            $standings[$kategori][$groupName][$awayId]['main'] += 1;
            $standings[$kategori][$groupName][$homeId]['gm'] += $homeGoals;
            $standings[$kategori][$groupName][$homeId]['gk'] += $awayGoals;
            $standings[$kategori][$groupName][$awayId]['gm'] += $awayGoals;
            $standings[$kategori][$groupName][$awayId]['gk'] += $homeGoals;

            if ($homeGoals > $awayGoals) {
                $standings[$kategori][$groupName][$homeId]['menang'] += 1;
                $standings[$kategori][$groupName][$homeId]['poin'] += 3;
                $standings[$kategori][$groupName][$awayId]['kalah'] += 1;
            } elseif ($homeGoals < $awayGoals) {
                $standings[$kategori][$groupName][$awayId]['menang'] += 1;
                $standings[$kategori][$groupName][$awayId]['poin'] += 3;
                $standings[$kategori][$groupName][$homeId]['kalah'] += 1;
            } else {
                $standings[$kategori][$groupName][$homeId]['seri'] += 1;
                $standings[$kategori][$groupName][$homeId]['poin'] += 1;
                $standings[$kategori][$groupName][$awayId]['seri'] += 1;
                $standings[$kategori][$groupName][$awayId]['poin'] += 1;
            }
        }

        foreach ($standings as $kategori => $groups) {
            ksort($groups, SORT_NATURAL);

            foreach ($groups as $groupName => $rows) {
                $computed = array_map(function (array $row): array {
                    $row['sg'] = $row['gm'] - $row['gk'];

                    return $row;
                }, array_values($rows));

                usort($computed, function (array $a, array $b): int {
                    return [$b['poin'], $b['sg'], $b['gm'], strtolower($a['nama_tim'])]
                        <=> [$a['poin'], $a['sg'], $a['gm'], strtolower($b['nama_tim'])];
                });

                $groups[$groupName] = $computed;
            }

            $standings[$kategori] = $groups;
        }

        return $standings;
    }

    /**
     * Siapkan data bagan fase gugur (Knockout Bracket) per kategori dan babak.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getKnockoutBrackets(): array
    {
        $brackets = [];
        foreach (array_keys(Team::KATEGORI_LIST) as $kategori) {
            $brackets[$kategori] = [
                'has_matches' => false,
                'stages' => array_fill_keys(MatchModel::KNOCKOUT_STAGES, []),
            ];
        }

        $matches = MatchModel::query()
            ->with([
                'homeTeam:id,nama_tim,asal_sekolah,kategori,logo_tim',
                'awayTeam:id,nama_tim,asal_sekolah,kategori,logo_tim',
            ])
            ->whereIn('babak', MatchModel::KNOCKOUT_STAGES)
            ->orderBy('waktu_tanding')
            ->orderBy('id')
            ->get();

        foreach ($matches as $match) {
            $kategori = $match->homeTeam?->kategori ?? $match->awayTeam?->kategori ?? Team::KATEGORI_PUTRA;
            if (! isset($brackets[$kategori])) {
                continue;
            }

            $homeGoals = (int) $match->skor_home;
            $awayGoals = (int) $match->skor_away;
            $winner = null;
            if ($match->status_match === 'finished' && $homeGoals !== $awayGoals) {
                $winner = $homeGoals > $awayGoals ? 'home' : 'away';
            }

            $brackets[$kategori]['has_matches'] = true;
            $brackets[$kategori]['stages'][$match->babak][] = [
                'id' => $match->id,
                'babak' => $match->babak,
                'home_name' => $match->homeTeam?->nama_tim ?? 'TBD',
                'home_school' => $match->homeTeam?->asal_sekolah ?? '',
                'away_name' => $match->awayTeam?->nama_tim ?? 'TBD',
                'away_school' => $match->awayTeam?->asal_sekolah ?? '',
                'skor_home' => $homeGoals,
                'skor_away' => $awayGoals,
                'status_match' => $match->status_match,
                'waktu_tanding_formatted' => $match->waktu_tanding_formatted,
                'lapangan' => $match->lapangan,
                'winner' => $winner,
            ];
        }

        return $brackets;
    }

    /**
     * @param  array<int, array<string, mixed>>  $groupRows
     */
    private function ensureTeamRow(array &$groupRows, Team $team): void
    {
        if (isset($groupRows[$team->id])) {
            return;
        }

        $groupRows[$team->id] = [
            'team_id' => $team->id,
            'nama_tim' => $team->nama_tim,
            'asal_sekolah' => $team->asal_sekolah,
            'logo_tim' => $team->logo_tim,
            'main' => 0,
            'menang' => 0,
            'seri' => 0,
            'kalah' => 0,
            'gm' => 0,
            'gk' => 0,
            'sg' => 0,
            'poin' => 0,
        ];
    }
}
