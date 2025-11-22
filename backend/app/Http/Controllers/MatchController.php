<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        // Cargar partidos con los equipos
        $matches = MatchModel::with(['homeTeam:id,name', 'awayTeam:id,name'])
            ->orderBy('played_at', 'asc')
            ->get();

        // Transformar la salida para solo incluir lo necesario
        $cleaned = $matches->map(function ($match) {
            return [
                'id' => $match->id,
                'home_team' => [
                    'id' => $match->homeTeam->id,
                    'name' => $match->homeTeam->name,
                ],
                'away_team' => [
                    'id' => $match->awayTeam->id,
                    'name' => $match->awayTeam->name,
                ],
                'home_score' => $match->home_score,
                'away_score' => $match->away_score,
                'played_at' => $match->played_at,
            ];
        });

        return response()->json($cleaned);
    }

    public function storeResult(Request $request, $id)
    {
        $data = $request->validate([
            'home_score' => 'required|integer|min:0',
            'away_score' => 'required|integer|min:0',
        ]);

        $match = MatchModel::findOrFail($id);

        $match->home_score = $data['home_score'];
        $match->away_score = $data['away_score'];
        $match->played_at = now();
        $match->save();

        return response()->json($match);
    }
}
