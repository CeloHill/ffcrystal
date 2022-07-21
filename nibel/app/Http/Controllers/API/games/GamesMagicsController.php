<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesMagics;
use App\GamesMagicsCategories;
use App\Games;
use App\GamesMagicsCharacters;
use App\GamesMagicsBuy;
use App\GamesMagicsFind;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesMagicsController extends Controller
{
    public function index(){
        $table       = 'games_magics';
        $filtro      = request('filter');
        $campos      = ['games_magics.id', 'games_magics.games_id', 'games_magics_categories_id', 'games_magics.title', 'price', 'price_sell', 'order'];
        $join        = [['games_magics_categories', 'games_magics_categories_id', '=', 'games_magics_categories.id']];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $armors   = new GamesMagics();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setJoin      ($join);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Mágica', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $armors->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('price', 'Valor de Compra', 'price', true);
        $listagem->setListFields('price_sell', 'valor de Venda', 'price_sell', true);
        $listagem->setListFields('order', 'Ordem', 'order', true);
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
                $where['game'] = ['where' => ['games_magics.games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesMagics();
        $table      = $mTable->getTable();

        $game            = new Games();
        $categories      = new GamesMagicsCategories();
        $magicsBuy       = new GamesMagicsBuy();
        $magicsCharacter = new GamesMagicsCharacters();
        $magicsFind      = new GamesMagicsFind();
        $formulario      = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.games_magics_categories_id', 'Tipo', 'select', $categories->getByIdForTable($info->games_magics_categories_id), 4);
        $formulario->setList($categories->getForTable());
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 12);
        $formulario->createRow();  
        $formulario->setFields($table.'.mp', 'MP', 'text', $info->mp, 2);
        $formulario->setFields($table.'.ap_cost', 'AP', 'text', $info->ap_cost, 2);
        $formulario->setFields($table.'.ap_max', 'AP (Máx.)', 'text', $info->ap_max, 2);
        $formulario->setFields($table.'.price', 'Preço Compra', 'text', $info->price, 2);
        $formulario->setFields($table.'.price_sell', 'Preço Venda', 'text', $info->price_sell, 2);
        $formulario->createRow();  
        $formulario->setFields('games_magics_find.games_locations_id', 'Onde Comprar', 'multiple', $magicsBuy->getByMagic($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setMicropanel('games_locations');
        $formulario->setFields('games_magics_buy.games_locations_id', 'Onde Encontrar', 'multiple', $magicsFind->getByMagic($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setMicropanel('games_locations');
        $formulario->createRow();  
        $formulario->setFields($table.'.purchase_note', 'Observações de Compra', 'textarea', $info->purchase_note, 6);
        $formulario->setFields($table.'.acquire', 'Como adquirir', 'textarea', $info->acquire, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.status_effect', 'Efeito nos Status', 'editor', $info->status_effect, 6);
        $formulario->setHeight(200);
        $formulario->setFields($table.'.note', 'Observação', 'editor', $info->note, 6);
        $formulario->setHeight(200);
        $formulario->createRow();
        $formulario->setFields('games_magics_characters.games_characters_id', 'Personagens', 'multiple', $magicsCharacter->getByMagic($info->id), 6);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 6);
        if($id > 0){
            $formulario->setPath('/guias/magias/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/magias/{id}/');  
        }        
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 2, true);
        $formulario->createRow();

        $formulario->createPanel('Magia');

        $formulario->setFields($table.'.hp', 'HP', 'text', $info->hp, 1);
        $formulario->setFields($table.'.str', 'STR', 'text', $info->str, 1);
        $formulario->setFields($table.'.vit', 'VIT', 'text', $info->vit, 1);
        $formulario->setFields($table.'.mag', 'MAG', 'text', $info->mag, 1);
        $formulario->setFields($table.'.spr', 'SPR', 'text', $info->spr, 1);
        $formulario->setFields($table.'.spd', 'SPD', 'text', $info->spd, 1);
        $formulario->setFields($table.'.eva', 'EVA', 'text', $info->eva, 1);
        $formulario->setFields($table.'.hit', 'HIT', 'text', $info->hit, 1);
        $formulario->setFields($table.'.luck', 'LUCK', 'text', $info->luck, 1);
        $formulario->createRow();
        $formulario->setFields($table.'.elemental_attack', 'Elemento Ataque', 'textarea', $info->elemental_attack, 6);
        $formulario->setFields($table.'.elemental_defense', 'Elemento Defesa', 'textarea', $info->elemental_defense, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.status_attack', 'Status Ataque', 'textarea', $info->status_attack, 6);
        $formulario->setFields($table.'.status_defense', 'Status Defesa', 'textarea', $info->status_defense, 6);
        $formulario->createRow();
        $formulario->createPanel('Alterações em Status');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesMagics();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
