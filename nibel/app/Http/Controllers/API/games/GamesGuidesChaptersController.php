<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSkillsItens;
use App\Games;
use App\GamesGuidesChapters;
use App\GamesSkillsCharacters;
use App\GamesSkillsTypes;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesGuidesChaptersController extends Controller
{
    public function index(){
        $table       = 'games_guides_chapters';
        $filtro      = request('filter');
        $campos      = ['games_guides_chapters.id','games_guides_chapters.games_id', 'games_guides_chapters.order', 'games_guides_chapters.active',  'games_guides_chapters.name', 'games_guides_chapters.description'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $games      = new Games();
        $chapters   = new GamesGuidesChapters();
        $listagem   = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Capítulo', ['name', 'description'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $chapters->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('active', 'Ativo', 'active', true, '120px');
        $listagem->setListFields($table . '.order', 'Order', 'order', true, '120px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.description', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']]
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
        $mTable     = new GamesGuidesChapters();
        $table      = $mTable->getTable();

        $game          = new Games();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'text', $info->description, 12);
        $formulario->setHeight('300px');
        $formulario->createRow();  
        $formulario->setFields($table.'.files_id', 'Imagem', 'files', [$info->files_id], 10);
        if($id > 0){
            $formulario->setPath('/games/guias/detonado/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/detonado/{id}/');  
        }               
        $formulario->setMax(1);
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 2);
        $formulario->createRow();
        $formulario->setFields($table.'.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();
        $formulario->createPanel('Capítulo');
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesGuidesChapters();
        $chapters = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($chapters as $chapter) {
            $retorno[] = array('code' => $chapter->code, 'label' => $chapter->label);
        }

        return response()->json($retorno);
    }

}
