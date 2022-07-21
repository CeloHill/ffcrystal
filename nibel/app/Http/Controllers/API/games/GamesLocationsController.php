<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesLocations;
use App\GamesLocationsTypes;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesLocationsController extends Controller
{
    public function index(){
        $table       = 'games_locations';
        $filtro      = request('filter');
        $campos      = ['games_locations.id', 'games_locations_types.title as type', 'games.title as game', 'games_locations.games_id', 'games_locations.games_locations_types_id', 'games_locations.games_locations_parent_id', 'games_locations.title', 'games_locations.body'];
        $join        = [['games_locations_types', 'games_locations_types.id', '=', 'games_locations.games_locations_types_id']];
        $leftJoin    = [['games', 'games.id', '=', 'games_locations.games_id']];

        $locations       = new GamesLocations();
        $listagem        = new ListagemController($table);
        $listagem->setAlert     ('body', 'empty', 'Esse registro não possui corpo definido.');
        $listagem->setFields    ($campos);
        $listagem->setJoin      ($join);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Locais', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $locations->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('type', 'Tipo', 'type', true, '210px');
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
                $where['game'] = ['where' => [$table . '.games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesLocations();
        $table      = $mTable->getTable();

        $game       = new Games();
        $types      = new GamesLocationsTypes();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setMaxLength(250);  
        $formulario->setFields($table . '.games_locations_types_id', 'Types', 'select', $types->getLocationById($info->games_locations_types_id), 4, true);
        $formulario->setList($types->getLocationsTypesForTable());
        $formulario->createRow();

        $formulario->setFields($table . '.img', 'Imagem Principal', 'files', [$info->img], 4);
        if($id > 0){
            $formulario->setPath('/guias/local/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/local/{id}/');  
        } 
        $formulario->setMax(1);
        $formulario->setFields($table . '.games_locations_parent_id', 'Local Pai', 'select', $mTable->getLocationsById($info->games_locations_parent_id), 4);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setFields($table . '.description', 'Descrição', 'text', $info->description, 4);
        $formulario->setMaxLength(250);  
        $formulario->createRow();
        $formulario->setFields($table . '.map_top', 'Mapa Top', 'text', $info->map_top, 2);
        $formulario->setFields($table . '.map_left', 'Mapa Left', 'text', $info->map_left, 2);
        $formulario->createRow();

        $formulario->setFields($table . '.body', 'Local', 'editor', $info->body, 12);
        $formulario->createRow();
        $formulario->setFields($table . '.division', 'Divisão', 'textarea', $info->division, 12);
        $formulario->createRow();

        $formulario->createPanel('Local');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function autocomplete($game = 0)
    {
        $model = new GamesLocations();
        $locations = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($locations as $location) {
            $retorno[] = array('code' => $location->code, 'label' => $location->label);
        }

        return response()->json($retorno);
    }

}
