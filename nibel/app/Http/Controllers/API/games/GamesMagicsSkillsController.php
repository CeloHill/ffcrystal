<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesMagicsSkills;
use App\GamesMagics;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesMagicsSkillsController extends Controller
{
    public function index(){
        $table       = 'games_magics_skills';
        $filtro      = request('filter');
        $campos      = ['games_magics_skills.id', 'games.title as game', 'games_magics.title as magic', 'games_magics_id', 'games_magics_skills.games_id', 'name', 'games_magics_skills.ap', 'games_magics_skills.mp', 'games_magics_skills.order'];
        $leftJoin     = [['games', 'games_id', '=', 'games.id']];
        $join        = [['games_magics', 'games_magics_id', '=', 'games_magics.id']];

        $game        = new Games();
        $listagem    = new ListagemController($table);
        $listagem->setJoin      ($join);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Habilidade', 'name', true, false, false, false, 'main-data');
        $listagem->setListFields('magic', 'Magia', 'magic', true, '250px');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $game->getForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('ap', 'AP', 'ap', true, '120px');
        $listagem->setListFields('mp', 'MP', 'mp', true, '120px');
        $listagem->setListFields('order', 'Ordem', 'order', true, '120px');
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
                $where['game'] = ['where' => ['games_magics_skills.games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesMagicsSkills();
        $table      = $mTable->getTable();

        $game          = new Games();
        $magics        = new GamesMagics();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields('games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 4, true);
        $formulario->setFields('games_magics_id', 'Magia', 'select', $magics->getByIdForTable($info->games_magics_id), 4, true);
        $formulario->setSource('api/gamesMagics/autocomplete');
        $formulario->createRow(); 
        $formulario->setFields($table.'.effect', 'Descrição', 'textarea', $info->effect, 12); 
        $formulario->createRow();  
        $formulario->setFields($table.'.ap', 'AP', 'text', $info->ap, 3);
        $formulario->setFields($table.'.mp', 'MP', 'text', $info->mp, 3);
        $formulario->setFields($table.'.quantity', 'Quantidade', 'text', $info->quantity, 3);
        $formulario->setHint("Magias em alguns games podem não envolver MP e sim quantidade de uso.");
        $formulario->setFields($table.'.ap_icon', 'AP Ícone', 'files', [$info->ap_icon], 3);
        if($id > 0){
            $formulario->setPath('/guias/magias/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/magias/{id}/');  
        }   
        $formulario->setMax(1);
        $formulario->createRow();  
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 3);
        $formulario->createRow();  

        $formulario->createPanel('Categoria');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);

        return response()->json($formulario->getJson());
    }

}
