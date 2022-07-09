<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesStatus;
use Illuminate\Http\Request;

class GamesStatusController extends Controller
{
    public function getStatus()
    {
        $Status = new GamesStatus();
        return response()->json($Status->getStatus());
    }
}
