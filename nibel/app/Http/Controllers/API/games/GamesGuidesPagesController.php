<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSkillsItens;
use App\Games;
use App\GamesGuidesPages;
use App\GamesGuidesPagesLocations;
use App\GamesGuidesPagesCharacters;
use App\GamesGuidesChapters;
use App\GamesSkillsCharacters;
use App\GamesSkillsTypes;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesGuidesPagesController extends Controller
{
    public function index(){
        $table       = 'games_guides_pages';
        $filtro      = request('filter');
        $campos      = ['games_guides_pages.id', 'games_guides_pages.games_id', 'games_guides_pages.views', 'games_guides_pages.games_guides_chapters_id', 'games_guides_pages.order', 'games_guides_pages.active',  'games_guides_pages.name', 'games_guides_pages.description'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id'], ['games_guides_chapters', 'games_guides_chapters_id', '=', 'games_guides_chapters.id']];

        $games      = new Games();
        $pages      = new GamesGuidesPages();
        $listagem   = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Página', ['name', 'description'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $pages->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('games_guides_chapters', 'Capítulo', ['controller' => 'App\GamesGuidesChapters', 'method' => 'getChaptersForTableList', 'var' => 'games_guides_chapters_id'], true, '150px', false, false, false, 'multiple');
        $listagem->setListFields('active', 'Ativo', 'active', true, '120px');
        $listagem->setListFields($table . '.order', 'Order', 'order', true, '120px');
        $listagem->setListFields($table . '.views', 'Views', 'views', true);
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
        $mTable     = new GamesGuidesPages();
        $table      = $mTable->getTable();

        $game          = new Games();
        $chapters      = new GamesGuidesChapters();
        $formulario    = new FormController();
        $pageLocations = new GamesGuidesPagesLocations();
        $pageChars     = new GamesGuidesPagesCharacters();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 4, true);
        $formulario->setFields($table.'.games_guides_chapters_id', 'Capítulo', 'select', $chapters->getDataById($info->games_guides_chapters_id), 4);
        $formulario->setSource('api/gamesGuidesChapters/autocomplete');
        $formulario->createRow();
        $formulario->setFields('games_guides_pages_locations.games_locations_id', 'Locais citados', 'multiple', $pageLocations->getByPage($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');        
        $formulario->setMicropanel('games_locations');
        $formulario->setFields('games_guides_pages_characters.games_characters_id', 'Personagens', 'multiple', $pageChars->getByPage($info->id), 6);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'text', $info->description, 12);
        $formulario->createRow();
        $formulario->setFields($table.'.body', 'Corpo', 'editor', $info->body, 12);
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
        $formulario->createPanel('Página');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesSkills();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
