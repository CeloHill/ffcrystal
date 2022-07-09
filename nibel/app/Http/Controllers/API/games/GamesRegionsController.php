<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesRegions;

class GamesRegionsController extends Controller
{
    public function getRegions()
    {
        $Region = new GamesRegions();
        return response()->json($Region->getRegions());
    }
}
