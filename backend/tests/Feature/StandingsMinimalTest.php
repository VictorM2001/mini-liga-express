<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Team;
use App\Models\MatchModel;

class StandingsMinimalTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function minimal_standings_test_for_victory_and_draw()
    {
        // crear dos equipos
        $t1 = Team::create(['name' => 'Barcelona']);
        $t2 = Team::create(['name' => 'Real Madrid']);

        // partido 1: Barcelona 2-0 Real Madrid (victoria de Barcelona)
        MatchModel::create([
            'home_team_id' => $t1->id,
            'away_team_id' => $t2->id,
            'home_score' => 2,
            'away_score' => 0,
            'played_at' => now(),
        ]);

        // partido 2: Barcelona 1-1 Real Madrid (empate)
        MatchModel::create([
            'home_team_id' => $t1->id,
            'away_team_id' => $t2->id,
            'home_score' => 1,
            'away_score' => 1,
            'played_at' => now(),
        ]);

        $response = $this->getJson('/api/standings');
        $response->assertStatus(200);

        $data = $response->json();

        // Expectativas:
        // Barcelona: victoria (3) + empate (1) = 4 puntos
        // Real Madrid: derrota (0) + empate (1) = 1 punto

        $this->assertEquals('Barcelona', $data[0]['name']);
        $this->assertEquals(4, $data[0]['points']);

        $this->assertEquals('Real Madrid', $data[1]['name']);
        $this->assertEquals(1, $data[1]['points']);
    }
}
