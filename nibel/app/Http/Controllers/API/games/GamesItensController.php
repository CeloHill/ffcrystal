<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesItens;
use App\Games;
use App\GamesItensFind;
use App\GamesItensCategories;
use App\GamesItensBuy;
use App\GamesItensTargets;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesItensController extends Controller
{
    public function index(){
        $table       = 'games_itens';
        $filtro      = request('filter');
        $campos      = ['files.folder', 'files.title', 'games_itens.icon', 'games_itens.id', 'games.title as game', 'games_itens.order', 'games_itens_categories.title as category', 'games_itens.games_id', 'games_itens_categories_id', 'games_itens.games_itens_targets_id', 'games_itens.title as name', 'games_itens.image', 'games_itens.description', 'games_itens.acquire', 'games_itens.objective', 'games_itens.price_buy', 'games_itens.price_sell'];
        $leftJoin    = [['files', 'files.id', '=', 'games_itens.icon'], ['games', 'games_id', '=', 'games.id'], ['games_itens_categories', 'games_itens_categories_id', '=', 'games_itens_categories.id']];
        

        $armors   = new GamesItens();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Ítens', ['name', 'description', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $armors->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('category', 'Categoria', 'category', true);
        $listagem->setListFields($table . '.price_buy', 'Preço de Compra', 'price_buy', true, '200px');
        $listagem->setListFields($table . '.order', 'Ordem', 'order', true, '100px');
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
        $mTable     = new GamesItens();
        $table      = $mTable->getTable();

        $game          = new Games();
        $itensBuy      = new GamesItensBuy();
        $itensFind     = new GamesItensFind();
        $itensCateg    = new GamesItensCategories();
        $itensTarg     = new GamesItensTargets();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 3, true);
        $formulario->setFields($table.'.games_itens_categories_id', 'Categoria', 'select', $itensCateg->getDataById($info->games_itens_categories_id), 3, true);
        $formulario->setList($itensCateg->getForTable());
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.icon', 'Ícone', 'files', [$info->icon], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/itens/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/itens/{id}/');  
        }     
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->createRow();  
        $formulario->setFields($table.'.games_itens_targets_id', 'Alvos', 'select', $itensTarg->getDataById($info->games_itens_targets_id), 2, false);
        $formulario->setList($itensTarg->getForTable());
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.price_buy', 'Preço de Compra', 'text', $info->price_buy, 2, false);
        $formulario->setFields($table.'.price_sell', 'Preço de Venda', 'text', $info->price_sell, 2, false);
        $formulario->setFields($table.'.power', 'Power', 'text', $info->power, 2, false);
        $formulario->setFields($table.'.effect_level', 'Level do efeito', 'text', $info->effect_level, 2, false);
        $formulario->setFields($table.'.duplications_unit', 'Unidades de Duplicação', 'text', $info->duplications_unit, 2, false);
        $formulario->createRow();  
        $formulario->setFields($table.'.objective', 'Objetivo', 'editor', $info->objective, 6, false);
        $formulario->setHeight(300);
        $formulario->setFields($table.'.objective_eng', 'Objetivo em inglês', 'editor', $info->objective_eng, 6, false);
        $formulario->setHeight(300);
        $formulario->createRow();
        $formulario->setFields($table.'.description', 'Descrição', 'editor', $info->description, 6, false);  
        $formulario->setHeight(300);
        $formulario->setFields($table.'.description_eng', 'Descrição Inglês', 'editor', $info->description_eng, 6, false);  
        $formulario->setHeight(300);
        $formulario->createRow();  
        $formulario->setFields('games_itens_buy.games_locations_id', 'Onde comprar', 'multiple', $itensBuy->getByItem($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id . '/');
        $formulario->setFields('games_itens_find.games_locations_id', 'Onde encontrar', 'multiple', $itensFind->getByItem($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id . '/');
        $formulario->createRow();  
        $formulario->setFields($table.'.purchase_note', 'Observações de Compra', 'editor', $info->purchase_note, 6, false);
        $formulario->setHeight(300);
        $formulario->setFields($table.'.find_note', 'Observações para encontrar', 'editor', $info->find_note, 6, false);
        $formulario->setHeight(300);
        $formulario->createRow();
        $formulario->setFields($table.'.effect', 'Efeito Adicionado', 'textarea', $info->effect, 6, false);
        $formulario->setFields($table.'.acquire', 'Como adquirir', 'textarea', $info->acquire, 6, false);  
        $formulario->createRow();  
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 1, true);  
        $formulario->createRow();  

        $formulario->createPanel('Item');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete($game = 0)
    {
        $model = new GamesItens();
        $games = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
