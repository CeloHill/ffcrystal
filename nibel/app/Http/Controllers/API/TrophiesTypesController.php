<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Trophies;
use App\TrophiesTypes;
use App\Games;
use App\Http\Controllers\API\ListagemController;

class TrophiesTypesController extends Controller
{

    public function getForAutocomplete()
    {
        $model = new TrophiesTypes();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }
    
}
