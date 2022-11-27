<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSkillsItens;
use App\Games;
use App\GamesCharacters;
use App\GamesElements;
use App\GamesSkills;
use App\GamesSkillsCharacters;
use App\GamesSkillsTypes;
use App\GamesSystemJobsSkillsList;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesSkillsController extends Controller
{
    public function index(){
        $table       = 'games_skills';
        $filtro      = request('filter');
        $campos      = ['games_skills.id','games_skills.order','games_skills.games_id', 'games.title as game', 'games_skills_types.name as type', 'games_characters.name as character', 'games_skills_types_id', 'games_skills.title', 'games_skills.subtitle'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id'], ['games_skills_types', 'games_skills_types_id', '=', 'games_skills_types.id'], ['games_skills_characters', 'games_skills.id', '=', 'games_skills_id'], ['games_characters', 'games_skills_characters.games_characters_id', '=', 'games_characters.id']];

        $games      = new Games();
        $skills     = new GamesSkills();
        $listagem   = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Habilidade', ['title', 'subtitle', 'character'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $skills->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('type', 'Tipo', 'type', true, '120px');
        $listagem->setListFields($table . '.order', 'Ordem', 'order', true, '100px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.subtitle', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games_characters.name', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['game'])){
                $where['game'] = ['where' => ['games_skills.games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesSkills();
        $table      = $mTable->getTable();

        $game          = new Games();
        $types         = new GamesSkillsTypes();
        $characters    = new GamesSkillsCharacters();
        $charactersL   = new GamesCharacters();
        $jobs          = new GamesSystemJobsSkillsList();
        $itens         = new GamesSkillsItens();
        $element       = new GamesElements();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setOnChange('getOrdem');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 3, true);
        $formulario->setFields($table.'.subtitle', 'Subtítulo', 'text', $info->subtitle, 3);
        $formulario->setFields($table.'.games_skills_types_id', 'Tipo', 'select', $types->getDataById($info->games_skills_types_id), 3, true);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_skills_types_id'], 'fas fa-thumbtack');
        $formulario->setList($types->getForTable());
        $formulario->createRow();
        $formulario->setFields($table.'.description', 'Descrição', 'editor', $info->description, 12);
        $formulario->setHeight('300px');
        $formulario->createRow();  
        $formulario->setFields($table.'.acquire', 'Como Obter', 'editor', $info->acquire, 12);
        $formulario->setHeight('300px');
        $formulario->createRow();  
        $formulario->setFields('games_system_jobs_skills_list.games_system_jobs_id', 'Jobs', 'multiple', $jobs->getBySkill($info->id), 4);
        $formulario->setSource('api/gamesSystemJobs/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => 'games_system_jobs_skills_list.games_system_jobs_id'], 'fas fa-thumbtack');
        $formulario->setFields('games_skills_characters.games_characters_id', 'Personagens', 'multiple', $characters->getBySkill($info->id), 4);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_skills_types_id'], 'fas fa-thumbtack');
        $formulario->setFields('games_skills_itens.games_itens_id', 'Ítens', 'multiple', $itens->getBySkill($info->id), 4);
        $formulario->setSource('api/gamesItens/autocomplete');
        $formulario->createRow();
        $formulario->setFields($table.'.ap', 'AP/JP', 'text', $info->ap, 1);
        $formulario->setFields($table.'.mp', 'MP', 'text', $info->mp, 1);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_skills_types_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.range', 'Range', 'text', $info->range, 1);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.range'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.speed', 'Speed', 'text', $info->speed, 1);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.speed'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.effect', 'Efeito', 'text', $info->effect, 1);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.effect'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 7);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.image'], 'fas fa-thumbtack');
        if($id > 0){
            $formulario->setPath('/games/guias/skills/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/skills/{id}/');  
        }               
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->setFields($table.'.atb_cost', 'Custo ATB', 'text', $info->atb_cost, 'auto');
        $formulario->setFields($table.'.stagger_rate', 'Stagger Rate', 'text', $info->stagger_rate, 'auto');
        $formulario->setFields($table.'.stagger_rate_pressure', 'Stagger Rate Pressure', 'text', $info->stagger_rate_pressure, 'auto');
        $formulario->setFields($table.'.atb_regain', 'Reganho de ATB', 'text', $info->atb_regain, 'auto');
        $formulario->setFields($table.'.interrupt_strength', 'Força interrupta', 'text', $info->interrupt_strength, 'auto');
        $formulario->setFields($table.'.interrupt_defense', 'Defesa interrupta', 'text', $info->interrupt_defense, 'auto');
        $formulario->createRow();
        $formulario->setFields($table.'.element', 'Elemento', 'select', $element->getByIdForTable($info->element), 4);
        $formulario->setSource('api/gamesElements/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.element'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.power', 'Poder', 'text', $info->power, 4);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.power'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.rank', 'Rank', 'text', $info->rank, 4);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.rank'], 'fas fa-thumbtack');
        $formulario->createRow();  
        $formulario->setFields($table.'.trigger', 'Gatilho', 'text', $info->trigger, 4);
        $formulario->setFields($table.'.video', 'Vídeo', 'files', [$info->video], 4);
        if($id > 0){
            $formulario->setPath('/games/guias/skills/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/skills/{id}/');  
        }                      
        $formulario->setMax(1);
        $formulario->setFields($table.'.video_remaster', 'Vídeo Remaster', 'files', [$info->video_remaster], 4);
        if($id > 0){
            $formulario->setPath('/games/guias/skills/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/skills/{id}/');  
        }
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->setFields($table . '.order', 'Ordem', 'text', $info->order, 2);
        $formulario->setMaxLength(4);
        $formulario->createRow();

        $formulario->createPanel('Habilidade');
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
