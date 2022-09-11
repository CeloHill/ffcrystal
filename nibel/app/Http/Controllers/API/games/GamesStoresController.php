<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesLocations;
use App\GamesStoresItens;
use App\GamesItens;
use App\GamesStores;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesStoresController extends Controller
{
    public function index(){
        $table       = 'games_stores';
        $filtro      = request('filter');
        $campos      = ['games_stores.id', 'games.title as game', 'games_stores.games_id', 'games_stores.title', 'games_stores.desc'];
        $leftJoin    = [['games', 'games.id', '=', 'games_stores.games_id']];

        $stores       = new GamesStores();
        $listagem     = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Loja', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $stores->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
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
        $mTable     = new GamesStores();
        $table      = $mTable->getTable();

        $game       = new Games();
        $gameItens  = new GamesItens();
        $gameStoresItens  = new GamesStoresItens();
        $location   = new GamesLocations();
        $formulario = new FormController();
        $formulario->builder(true, 2);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setMaxLength(250);  
        $formulario->setFields($table . '.games_locations_id', 'Local', 'select', $location->getLocationsById($info->games_locations_id), 4);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->createRow();
        $formulario->setFields($table . '.desc', 'Descrição', 'text', $info->desc, 6);
        $formulario->setMaxLength(500);  
        $formulario->setFields($table . '.img', 'Imagem Principal', 'files', [$info->img], 6);
        if($id > 0){
            $formulario->setPath('/guias/stores/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/stores/{id}/');  
        } 
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->createPanel('Loja');
        
        $c = 0;
        $itensList = null;

        if($id > 0){
            $itensList = $gameStoresItens->getByStore($id);
        }    
        if(isset($itensList)){
            foreach($itensList as $k => $item){
                $formulario->setFields('games_stores_itens.games_itens_id[' . $k . ']', 'Item', 'select', $gameItens->getByIdForTable($item->games_itens_id), 4);
                $formulario->setSameRegister(true);
                if(!empty($info->games_id)){
                    $formulario->setSource('api/gamesItens/autocomplete/' . $info->games_id);
                }else{
                    $formulario->setSource('api/gamesItens/autocomplete');
                }
                $formulario->setFields('games_stores_itens.price_buy[' . $k . ']', 'Custo', 'number', $item->price_buy, 1);
                $formulario->setSameRegister(true);
                $formulario->setFields('games_stores_itens.order[' . $k . ']', 'Ordem', 'number', $item->order, 1);
                $formulario->setSameRegister(true);
                $formulario->createGroupRow();
                $formulario->createGroup('Ítem');    
                $c = $k;
            }
        }elseif($c === 0){
            $c++;
            $formulario->setFields('games_stores_itens.games_itens_id[' . $c . ']', 'Item', 'select', null, 4);
            $formulario->setSameRegister(true);
            if(!empty($info->games_id)){
                $formulario->setSource('api/gamesItens/autocomplete/' . $info->games_id);
            }else{
                $formulario->setSource('api/gamesItens/autocomplete');
            }
            $formulario->setFields('games_stores_itens.price_buy[' . $c . ']', 'Custo', 'number', null, 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_stores_itens.order[' . $c . ']', 'Ordem', 'number', null, 1);
            $formulario->setSameRegister(true);
            $formulario->createGroupRow();
            $formulario->createGroup('Ítem');
        }
        $formulario->createPanel('Ítens');

        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function autocomplete($game = 0)
    {
        $model = new GamesStores();
        $stores = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($stores as $store) {
            $retorno[] = array('code' => $store->code, 'label' => $store->label);
        }

        return response()->json($retorno);
    }

}
