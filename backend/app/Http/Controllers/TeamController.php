<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(){
        // Solo selecciona las columnas id y name y ordena por nombre
        $teams = Team::select('id', 'name')->orderBy('name')->get();
        return response()->json($teams);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:teams,name',
        ]);

        $team = Team::create($data);
        return response()->json($team, 201);
    }
}