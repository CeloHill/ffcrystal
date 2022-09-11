<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesLicenses;
use App\GamesLicensesCategories;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesLicensesController extends Controller
{
    public function index(){
        $table       = 'games_licenses';
        $filtro      = request('filter');
        $campos      = ['games_licenses.id', 'games.title as game', 'games_licenses.games_id', 'games_licenses.title'];
        $leftJoin    = [['games', 'games.id', '=', 'games_licenses.games_id']];

        $categories   = new GamesLicenses();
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
        $mTable     = new GamesLicenses();
        $table      = $mTable->getTable();

        $game       = new Games();
        $categories = new GamesLicensesCategories();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setMaxLength(250);  
        $formulario->setFields($table . '.games_licenses_categories_id', 'Categoria', 'select', $categories->getForSelect($info->games_licenses_categories_id, true), 3);
        $formulario->setSource('api/gamesLicensesCategories/autocomplete');
        $formulario->setFields($table . '.lp', 'Custo LP', 'number', $info->lp, 2);
        $formulario->createRow(); 
        $formulario->setFields($table . '.boards', 'Boards Relacionados', 'textarea', $info->boards, 6);
        $formulario->setMaxLength(500);  
        $formulario->setFields($table . '.unlock', 'Itens Liberados', 'textarea', $info->unlock, 6);
        $formulario->setMaxLength(500);  
        $formulario->createRow(); 
        $formulario->createPanel('Categoria de Licença');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function autocomplete($game = 0)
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
