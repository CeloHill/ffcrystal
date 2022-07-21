<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesCharactersRaces;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCharactersRacesController extends Controller
{
    public function index(){
        $table       = 'games_characters_races';
        $filtro      = request('filter');
        $campos      = ['games.title as game', 'games_characters_races.games_id', 'games_characters_races.id', 'games_characters_races.title'];
        $leftJoin    = [['games', 'games.id', '=', 'games_characters_races.games_id']];

        $listagem    = new ListagemController($table);
        $races       = new GamesCharactersRaces();
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $races->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['game'])){
                $where['game'] = ['where' => ['games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesCharactersRaces();
        $table      = $mTable->getTable();
        
        $game       = new Games();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 8, true);
        $formulario->createRow();  

        $formulario->setFields($table . '.body', 'Raça', 'editor', $info->body, 12);
        $formulario->createRow();  
        $formulario->setFields($table . '.image', 'Imagem Principal', 'files', [$info->image], 12);
        if($id > 0){
            $formulario->setPath('/guias/races/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/races/{id}/');  
        }         
        $formulario->createRow();  

        $formulario->createPanel('Job');
        
        return response()->json($formulario->getJson());
    }

    public function getForAutocomplete()
    {
        $model = new GamesCharactersRaces();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
