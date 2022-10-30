<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesDynamicContent;
use App\GamesDynamicContentArea;
use App\GamesDynamicContentAreas;
use App\Games;
use App\GamesDynamicContentCharacters;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesDynamicContentController extends Controller
{
    public function index(){
        $table       = 'games_dynamic_content';
        $filtro      = request('filter');
        $campos      = ['games_dynamic_content.id', 'games.title as game', 'games_dynamic_content.games_id', 'games_dynamic_content.title', 'games_dynamic_content.subtitle', 'games_dynamic_content.content', 'games_dynamic_content.pos'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];
        
        
        $dc       = new GamesDynamicContent();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Conteúdo', ['title', 'subtitle'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $dc->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('pos', 'Posição', 'pos', true, '200px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.subtitle', 'LIKE', $filtro['search'] . '%']],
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
        $mTable     = new GamesDynamicContent();
        $table      = $mTable->getTable();

        $game          = new Games();
        $area          = new GamesDynamicContentArea();
        $areas         = new GamesDynamicContentAreas();
        $characters    = new GamesDynamicContentCharacters();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.title', 'Título', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.subtitle', 'Subtítulo', 'text', $info->subtitle, 4);
        $formulario->createRow();
        $formulario->setFields('games_dynamic_content_characters.games_characters_id', 'Personagens', 'multiple', $characters->getByContent($info->id), 4, false);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setFields('games_dynamic_content_areas.games_dynamic_content_area_id', 'Área', 'multiple', $areas->getByContent($info->id), 4, true);
        $formulario->setList($area->getForTable());
        $formulario->setFields($table.'.pos', 'Posição', 'select', ($info->pos == 1) ? ['code' => 1, 'label'=> 'No centro'] : ['code' => 2, 'label'=> 'Na Lateral'], 4, true);
        $formulario->setList([['code' => 1, 'label'=> 'No centro'], ['code' => 2, 'label'=> 'Na Lateral']]);
        $formulario->createRow();  
        $formulario->setFields($table . '.content', 'Conteúdo', 'editor', $info->content, 12);
        $formulario->createRow();  

        $formulario->createPanel('Conteúdo Dinâmico');
        
        return response()->json($formulario->getJson());
    }

}
