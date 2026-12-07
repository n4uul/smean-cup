<?php

namespace Tests\Feature;

use App\Models\MatchModel;
use App\Models\Team;
use App\Models\User;
use App\Services\TournamentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentStandingsAndBracketTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_schedule_renders_cleanly_when_standings_and_brackets_are_empty(): void
    {
        $this->get(route('public.schedule'))
            ->assertOk()
            ->assertSee('Klasemen Grup')
            ->assertSee('Bagan Gugur')
            ->assertSee('Bagan fase gugur akan tampil setelah jadwal babak gugur dibuat panitia.');

        $this->get('/')
            ->assertOk()
            ->assertSee('Klasemen Grup')
            ->assertSee('Bagan Gugur');
    }

    public function test_group_standings_are_computed_and_sorted_per_category_and_group(): void
    {
        $teamA = $this->createTeam('Garuda A', 'putra');
        $teamB = $this->createTeam('Garuda B', 'putra');
        $teamC = $this->createTeam('Garuda C', 'putra');
        $juniorA = $this->createTeam('Junior A', 'putra_junior');
        $juniorB = $this->createTeam('Junior B', 'putra_junior');

        // Finished group matches for Putra - Grup A
        MatchModel::create([
            'team_home_id' => $teamA->id,
            'team_away_id' => $teamB->id,
            'waktu_tanding' => '2026-03-10 08:00:00',
            'lapangan' => 'Lapangan 1',
            'babak' => 'Grup A',
            'skor_home' => 4,
            'skor_away' => 1,
            'status_match' => 'finished',
        ]);
        MatchModel::create([
            'team_home_id' => $teamB->id,
            'team_away_id' => $teamC->id,
            'waktu_tanding' => '2026-03-10 09:00:00',
            'lapangan' => 'Lapangan 1',
            'babak' => 'Grup A',
            'skor_home' => 2,
            'skor_away' => 2,
            'status_match' => 'finished',
        ]);
        // Upcoming match should NOT count toward finished standings
        MatchModel::create([
            'team_home_id' => $teamA->id,
            'team_away_id' => $teamC->id,
            'waktu_tanding' => '2026-03-10 10:00:00',
            'lapangan' => 'Lapangan 1',
            'babak' => 'Grup A',
            'skor_home' => 0,
            'skor_away' => 0,
            'status_match' => 'upcoming',
        ]);

        // Finished group match for Putra Junior - Grup B
        MatchModel::create([
            'team_home_id' => $juniorA->id,
            'team_away_id' => $juniorB->id,
            'waktu_tanding' => '2026-03-10 11:00:00',
            'lapangan' => 'Lapangan 2',
            'babak' => 'Grup B',
            'skor_home' => 3,
            'skor_away' => 0,
            'status_match' => 'finished',
        ]);

        $standings = app(TournamentService::class)->getGroupStandings();

        $grupA = $standings['putra']['Grup A'];
        $this->assertCount(3, $grupA);
        $this->assertSame('Garuda A', $grupA[0]['nama_tim']);
        $this->assertSame(3, $grupA[0]['poin']);
        $this->assertSame(3, $grupA[0]['sg']);
        $this->assertSame(1, $grupA[0]['main']);

        // Team C (1 pt, SG 0, GM 2) vs Team B (1 pt, SG -3, GM 3)
        $this->assertSame('Garuda C', $grupA[1]['nama_tim']);
        $this->assertSame(1, $grupA[1]['poin']);
        $this->assertSame(0, $grupA[1]['sg']);
        $this->assertSame('Garuda B', $grupA[2]['nama_tim']);
        $this->assertSame(1, $grupA[2]['poin']);
        $this->assertSame(-3, $grupA[2]['sg']);

        $grupBJunior = $standings['putra_junior']['Grup B'];
        $this->assertCount(2, $grupBJunior);
        $this->assertSame('Junior A', $grupBJunior[0]['nama_tim']);
        $this->assertSame(3, $grupBJunior[0]['poin']);

        $this->get(route('public.schedule'))
            ->assertOk()
            ->assertSee('Grup A')
            ->assertSee('Garuda A')
            ->assertSee('Grup B')
            ->assertSee('Junior A');
    }

    public function test_knockout_brackets_are_grouped_per_category_and_render_on_schedule_page(): void
    {
        $putri1 = $this->createTeam('Putri Alpha', 'putri');
        $putri2 = $this->createTeam('Putri Beta', 'putri');

        MatchModel::create([
            'team_home_id' => $putri1->id,
            'team_away_id' => $putri2->id,
            'waktu_tanding' => '2026-03-15 14:00:00',
            'lapangan' => 'Garuda Arena',
            'babak' => 'Final',
            'skor_home' => 2,
            'skor_away' => 4,
            'status_match' => 'finished',
        ]);

        $brackets = app(TournamentService::class)->getKnockoutBrackets();

        $this->assertFalse($brackets['putra']['has_matches']);
        $this->assertTrue($brackets['putri']['has_matches']);
        $this->assertCount(1, $brackets['putri']['stages']['Final']);
        $this->assertSame('away', $brackets['putri']['stages']['Final'][0]['winner']);

        $this->get(route('public.schedule'))
            ->assertOk()
            ->assertSee('Putri Alpha')
            ->assertSee('Putri Beta');
    }

    private function createTeam(string $name, string $kategori): Team
    {
        return Team::create([
            'user_id' => User::factory()->create()->id,
            'nama_tim' => $name,
            'kategori' => $kategori,
            'asal_sekolah' => 'SMKN 1 Garut',
            'nama_pelatih' => 'Pelatih',
            'no_wa' => '08123456789',
            'status_verifikasi' => 'approved',
        ]);
    }
}
