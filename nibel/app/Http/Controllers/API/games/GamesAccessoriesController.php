<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesAccessories;
use App\Games;
use App\GamesAccessoriesBuy;
use App\GamesAccessoriesFind;
use App\GamesCharacters;
use App\GamesLocations;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesAccessoriesController extends Controller
{
    public function index(){
        $table       = 'games_accessories';
        $filtro      = request('filter');
        $campos      = ['games_accessories.id', 'games.title as game', 'games_id', 'title', 'icon', 'image', 'description', 'price', 'acquire', 'effect', 'purchase_note'];
        $leftJoin        = [['games', 'games_id', '=', 'games.id']];
        if(empty(request('orderBy'))){
            $orderBy = 'name';
        }
        $accessory = new GamesAccessories();
        $listagem  = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin      ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Acessório', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $accessory->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('price', 'Preço', 'price', true, '190px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['game'])){
                $where['game'] = ['where' => ['games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $orderBy, request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesAccessories();
        $table      = $mTable->getTable();

        $game               = new Games();
        $accessoriesBuy     = new GamesAccessoriesBuy();
        $accessoriesFind    = new GamesAccessoriesFind();
        $characters         = new GamesCharacters();
        $Locations          = new GamesLocations();
        $formulario         = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields('games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 6, false);
        $formulario->setFields($table.'.effect', 'Efeito', 'textarea', $info->effect, 6, false);
        $formulario->createRow(); 
        $formulario->setFields('games_accessories_find.games_locations_id', 'Onde Comprar', 'multiple', $accessoriesBuy->getByAccessory($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setFields('games_accessories_buy.games_locations_id', 'Onde Encontrar', 'multiple', $accessoriesFind->getByAccessory($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->createRow();  
        $formulario->setFields($table.'.purchase_note', 'Observações de Compra', 'textarea', $info->purchase_note, 6, false);
        $formulario->setFields($table.'.acquire', 'Como adquirir', 'textarea', $info->acquire, 6, false); 
        $formulario->createRow();  
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 6);
        // $formulario->setAspectRatio(200, 250);
        // $formulario->setHint("A imagem precisa ter pelo menos 400x400 pixels.");
        $formulario->setMax(1);
        $formulario->setFields($table.'.price', 'Preço', 'text', $info->price, 3);  
        $formulario->createRow();  

        $formulario->createPanel('Acessório');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete($game = 0)
    {
        $model = new GamesAccessories();
        $games = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
