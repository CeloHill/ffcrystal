<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesTypes;


class GamesTypesController extends Controller
{
    public function getTypes()
    {
        $Types = new GamesTypes();
        return response()->json($Types->getTypes());
    }
}
