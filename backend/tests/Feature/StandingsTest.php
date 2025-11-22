<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Team;
use App\Models\MatchModel;

class StandingsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_calculates_standings_correctly()
    {
        // Crear equipos
        $t1 = Team::create(['name' => 'A']);
        $t2 = Team::create(['name' => 'B']);
        $t3 = Team::create(['name' => 'C']);

        // Resultados de los partidos:
        // A 2-0 B  -> A +3 puntos
        MatchModel::create(['home_team_id' => $t1->id, 'away_team_id' => $t2->id, 'home_score' => 2, 'away_score' => 0, 'played_at' => now()]);

        // B 1-1 C  -> B +1, C +1
        MatchModel::create(['home_team_id' => $t2->id, 'away_team_id' => $t3->id, 'home_score' => 1, 'away_score' => 1, 'played_at' => now()]);

        // C 3-0 A  -> C +3 puntos
        MatchModel::create(['home_team_id' => $t3->id, 'away_team_id' => $t1->id, 'home_score' => 3, 'away_score' => 0, 'played_at' => now()]);

        $response = $this->getJson('/api/standings');
        $response->assertStatus(200);

        $data = $response->json();

        // Calcular los puntos esperados:
        // A: win vs B (3), loss vs C (0) => 3 pts, goals_for 2, against 3, goal_diff -1
        // B: loss vs A (0), draw vs C (1) => 1 pt, gf 1, ga 3, gd -2
        // C: draw vs B (1), win vs A (3) => 4 pts, gf 4, ga 1, gd +3

        $this->assertEquals('C', $data[0]['name']); // C Primero (4 pts)
        $this->assertEquals(4, $data[0]['points']);
        $this->assertEquals('A', $data[1]['name']); // A Segundo (3 pts)
        $this->assertEquals(3, $data[1]['points']);
        $this->assertEquals('B', $data[2]['name']); // B Tercero (1 pt)
        $this->assertEquals(1, $data[2]['points']);
    }
}