<?php

namespace App\Services;

use App\Models\Team;
use App\Models\MatchModel;

class StandingsService
{
    public function calculate(): array
    {
        // Estadísticas iniciales para cada equipo
        $teams = Team::all()->keyBy('id');
        $stats = [];

        foreach ($teams as $team) {
            $stats[$team->id] = [
                'team_id' => $team->id,
                'name' => $team->name,
                'played' => 0,
                'wins' => 0,
                'draws' => 0,
                'losses' => 0,
                'goals_for' => 0,
                'goals_against' => 0,
                'goal_diff' => 0,
                'points' => 0,
            ];
        }

        // Solo se tendrán en cuenta los partidos jugados (ambos resultados no nulos).
        $matches = MatchModel::whereNotNull('home_score')
                            ->whereNotNull('away_score')
                            ->get();

        foreach ($matches as $m) {
            $homeId = $m->home_team_id;
            $awayId = $m->away_team_id;
            $hs = (int) $m->home_score;
            $as = (int) $m->away_score;

            // Actualización de partidos jugados y goles
            $stats[$homeId]['played']++;
            $stats[$awayId]['played']++;
            $stats[$homeId]['goals_for'] += $hs;
            $stats[$homeId]['goals_against'] += $as;
            $stats[$awayId]['goals_for'] += $as;
            $stats[$awayId]['goals_against'] += $hs;

            // Resultados
            if ($hs > $as) {
                $stats[$homeId]['wins']++;
                $stats[$awayId]['losses']++;
                $stats[$homeId]['points'] += 3;
            } elseif ($hs < $as) {
                $stats[$awayId]['wins']++;
                $stats[$homeId]['losses']++;
                $stats[$awayId]['points'] += 3;
            } else {
                $stats[$homeId]['draws']++;
                $stats[$awayId]['draws']++;
                $stats[$homeId]['points'] += 1;
                $stats[$awayId]['points'] += 1;
            }
        }

        // Calcular los campos derivados y convertirlos en un array indexado
        $result = [];
        foreach ($stats as $t) {
            $t['goal_diff'] = $t['goals_for'] - $t['goals_against'];
            $result[] = $t;
        }

        // Ordenar: puntos descendentes, diferencia_de_goles descendente, goles_por_desc
        usort($result, function ($a, $b) {
            if ($a['points'] !== $b['points']) {
                return $b['points'] <=> $a['points'];
            }
            if ($a['goal_diff'] !== $b['goal_diff']) {
                return $b['goal_diff'] <=> $a['goal_diff'];
            }
            if ($a['goals_for'] !== $b['goals_for']) {
                return $b['goals_for'] <=> $a['goals_for'];
            }
            return 0;
        });

        // Agregar posición
        foreach ($result as $idx => &$row) {
            $row['position'] = $idx + 1;
        }

        return $result;
    }
    
    public function getCurrentStandings(): array
    {
        // Función auxiliar (alias) retrocompatible para el método principal calculate()
        return $this->calculate();
    }
}