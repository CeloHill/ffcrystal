<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesLocations;
use App\GamesLicensesCategories;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesLicensesCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_licenses_categories';
        $filtro      = request('filter');
        $campos      = ['games_licenses_categories.id', 'games.title as game', 'games_licenses_categories.games_id', 'games_licenses_categories.title'];
        $leftJoin    = [['games', 'games.id', '=', 'games_licenses_categories.games_id']];

        $categories   = new GamesLicensesCategories();
        $listagem     = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Categoria', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $categories->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        // return response()->json(['fuck']);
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
        $mTable     = new GamesLicensesCategories();
        $table      = $mTable->getTable();

        $game       = new Games();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.title', 'Nome', 'text', $info->title, 8, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow(); 
        $formulario->createPanel('Categoria de Licença');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function getForAutocomplete($game = 0)
    {
        $model = new GamesLicensesCategories();
        $stores = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($stores as $store) {
            $retorno[] = array('code' => $store->code, 'label' => $store->label);
        }

        return response()->json($retorno);
    }

}
