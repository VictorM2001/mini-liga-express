<?php

// Nota: 'goals_for' y 'goals_against' se mantienen solo porque están sugeridos en el README.
// La lógica de standings se calcula dinámicamente en App\Services\StandingsService.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = ['name'];

    public function homeMatches(): HasMany
    {
        return $this->hasMany(MatchModel::class, 'home_team_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(MatchModel::class, 'away_team_id');
    }
}