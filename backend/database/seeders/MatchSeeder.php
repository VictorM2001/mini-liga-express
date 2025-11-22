<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MatchModel;
use App\Models\Team;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        if ($teams->count() < 4) return;

        // crea 2 partidos sin resultado
        MatchModel::create([
            'home_team_id' => $teams[0]->id,
            'away_team_id' => $teams[1]->id
        ]);

        MatchModel::create([
            'home_team_id' => $teams[2]->id,
            'away_team_id' => $teams[3]->id
        ]);
    }
}