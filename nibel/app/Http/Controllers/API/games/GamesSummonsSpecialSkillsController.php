<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSummons;
use App\Games;
use App\GamesSummonsLevel;
use App\GamesElements;
use App\GamesSummonsSkills;
use App\GamesSummonsItens;
use App\GamesSummonsArmors;
use App\GamesSummonsWeapons;
use App\GamesSummonsSpecialSkills;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesSummonsSpecialSkillsController extends Controller
{
    public function index(){
        $table       = 'games_summons_special_skills';
        $filtro      = request('filter');
        $campos      = ['games_summons_special_skills.id', 'games.title as game', 'games_id', 'games_summons_special_skills.title', 'games_summons_special_skills.title', 'description', 'files_id'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $games   = new Games();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin      ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Habilidade', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $games->getForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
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
        $mTable     = new GamesSummonsSpecialSkills();
        $table      = $mTable->getTable();

        $game            = new Games();
        $summons         = new GamesSummons();
        $formulario      = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.files_id', 'Imagem', 'files', [$info->files_id], 4);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/summons/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/summons/{id}/');  
        }
        $formulario->createRow();
        $formulario->setFields($table.'.games_summons_id', 'Summons', 'select', $summons->getForSelect($info->games_summons_id, true), 4, true);
        $formulario->setSource('api/gamesSummons/autocomplete');
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'editor', $info->description, 12);
        $formulario->setHeight(200);
        $formulario->createRow();  
        $formulario->createPanel('Habilidade');
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesSummonsSpecialSkills();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
