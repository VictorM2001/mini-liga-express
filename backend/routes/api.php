<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\StandingsController;

Route::get('teams', [TeamController::class, 'index']);
Route::post('teams', [TeamController::class, 'store']);
Route::get('matches', [MatchController::class, 'index']);
Route::post('matches/{id}/result', [MatchController::class, 'storeResult']);
Route::get('standings', [StandingsController::class, 'index']);