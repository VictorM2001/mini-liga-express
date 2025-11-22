<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        collect(['Barcelona', 'Real Madrid', 'España', 'Argentina'])
            ->map(fn($n) => Team::create(['name' => $n]));
    }
}