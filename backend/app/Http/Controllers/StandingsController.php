<?php

namespace App\Http\Controllers;

use App\Services\StandingsService;

class StandingsController extends Controller
{
    protected $service;

    public function __construct(StandingsService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $standings = $this->service->calculate();
        return response()->json($standings);
    }
}