<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Trophies;
use App\TrophiesTypes;
use App\Games;
use App\Http\Controllers\API\ListagemController;

class TrophiesController extends Controller
{

    public function index()
    {
        $table       = 'trophies';
        $filtro      = request('filter');
        $campos      = ['trophies.id', 'trophies.trophies_types_id', 'trophies.games_id', 'trophies.order', 'trophies_types.name', 'trophies.name_ptbr', 'trophies.requirement_ptbr',  'trophies.name_en', 'trophies.requirement_en', 'files.folder', 'files.title'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id'], ['trophies_types', 'trophies_types_id', '=', 'trophies_types.id'], ['files', 'files.id', '=', 'trophies.image']];

        $games      = new Games();
        $trophies   = new Trophies();
        $listagem   = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name_ptbr', 'Trófeus (PT)', ['name_ptbr', 'requirement_ptbr', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('name_ptbr', 'Trófeus (En)', ['name_en', 'requirement_en'], true);
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $trophies->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('trophies_types', 'Tipo', ['controller' => 'App\TrophiesTypes', 'method' => 'getTypesForTableList', 'var' => 'trophies_types_id'], true, '150px', false, false, false, 'multiple');
        // $listagem->setListFields('active', 'Ativo', 'active', true, '120px');
        $listagem->setListFields('order', 'Order', 'order', true, '120px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name_ptbr', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.name_en', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.requirement_ptbr', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.requirement_en', 'LIKE', $filtro['search'] . '%']],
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
        $mTable     = new Trophies();
        $table      = $mTable->getTable();

        $game          = new Games();
        $tipos         = new TrophiesTypes();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.trophies_types_id', 'Tipo', 'select', $tipos->getDataById($info->trophies_types_id), 6);
        $formulario->setSource('api/trophiesTypes/autocomplete');
        $formulario->createRow();
        $formulario->setFields($table.'.name_ptbr', 'Nome', 'text', $info->name_ptbr, 6);
        $formulario->setFields($table.'.name_en', 'Nome (Inglês)', 'text', $info->name_en, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.requirement_ptbr', 'Descrição', 'editor', $info->requirement_ptbr, 6);
        $formulario->setFields($table.'.requirement_en', 'Descrição (Inglês)', 'editor', $info->requirement_en, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.guide_ptbr', 'Guia', 'editor', $info->guide_ptbr, 6);
        $formulario->setFields($table.'.guide_en', 'Guia (Inglês)', 'editor', $info->guide_en, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 6);
        if($id > 0){
            $formulario->setPath('/games/guias/trofeus/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/trofeus/{id}/');  
        }               
        $formulario->setMax(1);
        $formulario->setFields($table.'.group_name', 'Agrupamento', 'text', $info->group_name, 2);
        $formulario->setFields($table.'.rarity', 'Raridade', 'text', $info->rarity, 2);
        $formulario->setHint("Valores percentuais. <br>Não adicionar o símbolo % no final.<br>Quebra de decimal deve ser feita com ponto (.) não com vírgula. ");
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 2);
        $formulario->createRow();
        $formulario->createPanel('Troféu');
        
        return response()->json($formulario->getJson());
    }

    public function getForAutocomplete()
    {
        $model = new Trophies();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }
    
    public function getForAutocompleteTypes()
    {
        $model = new TrophiesTypes();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }
}
