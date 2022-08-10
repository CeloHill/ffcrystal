<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Polls;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use App\PollsOptions;

class PollsController extends Controller
{

    public function index()
    {
        $table       = 'polls';
        $filtro      = request('filter');
        $campos      = ['polls.id', 'polls.games_id', 'polls.question', 'polls.private'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $games      = new Games();
        $polls      = new Polls();
        $listagem   = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('question', 'Pergunta', 'question', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $polls->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('private', 'Privado', 'private', true, '120px');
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
        $mTable     = new Polls();
        $table      = $mTable->getTable();

        $game          = new Games();
        $options       = new PollsOptions();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $infoOptions = $options->getOptionsByPoll($info->id);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.question', 'Pergunta', 'text', $info->question, 4, true);
        $formulario->setFields($table.'.private', 'Privado', 'bool', $info->private, 2);
        $formulario->setWidth(90);
        $formulario->createRow();
        $formulario->setFields($table.'.start_at', 'Começa em', 'date', $info->start_at, 2, true);
        $formulario->setFields($table.'.end_at', 'Termina em', 'date', $info->end_at, 2, true);
        $formulario->createRow();
        for ($x = 0; $x <= 9; $x++) {
          $formulario->setFields('polls_options.text_option[' . $x . ']', 'Opção ' . ($x + 1), 'text', (isset($infoOptions[$x]) && !empty($infoOptions[$x]->text_option) ? $infoOptions[$x]->text_option : null), 10, ($x < 2) ? true : false);          
          $formulario->setFields('polls_options.order[' . $x . ']', 'Ordem ' . ($x + 1), 'number', (isset($infoOptions[$x]) && !empty($infoOptions[$x]->order) ? $infoOptions[$x]->order : null), 2, ($x < 2) ? true : false);
          // if($x === 0){
          //     $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', 1]);
          // }else{
          //     $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', ($x * 10)]);
          // }
          $formulario->createRow();
        }
        $formulario->createPanel('Enquetes');
        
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
