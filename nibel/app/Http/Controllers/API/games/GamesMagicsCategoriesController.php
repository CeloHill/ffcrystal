<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesMagicsCategories;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesMagicsCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_magics_categories';
        $filtro      = request('filter');
        $campos      = ['games_magics_categories.id', 'games.title as game', 'games_id', 'games_magics_categories.title', 'title_singular', 'description', 'icon'];
        $join        = [['games', 'games_id', '=', 'games.id']];

        $listagem    = new ListagemController($table);
        $listagem->setJoin      ($join);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Categoria', ['title', 'title_singular'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', 'game', true, '250px');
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
        $mTable     = new GamesMagicsCategories();
        $table      = $mTable->getTable();

        $game          = new Games();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields('games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.title_singular', 'Nome Singular', 'text', $info->title_singular, 4, true);
        $formulario->createRow(); 
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 12, true); 
        $formulario->createRow();  
        $formulario->setFields($table.'.icon', 'Ícone', 'files', [$info->icon], 12);
        $formulario->setMax(1);
        $formulario->createRow();  

        $formulario->createPanel('Categoria');
        
        return response()->json($formulario->getJson());
    }

}
