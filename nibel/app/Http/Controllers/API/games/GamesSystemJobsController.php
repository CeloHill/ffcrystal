<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSystemJobs;
use App\Games;
use App\GamesSkillsTypes;
use App\GamesSystemJobsSprites;
use App\GamesSystemJobsStatus;
use App\GamesSystemJobsPortraits;
use App\GamesArmorsCategories;
use App\GamesSystemJobsSkillsList;
use App\GamesWeaponsCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesSystemJobsController extends Controller
{
    public function index(){
        $table       = 'games_system_jobs';
        $filtro      = request('filter');
        $campos      = ['games.title as game', 'games_system_jobs.games_id', 'games_system_jobs.id', 'games_system_jobs.title', 'games_system_jobs.order'];
        $leftJoin    = [['games', 'games.id', '=', 'games_system_jobs.games_id']];

        $listagem  = new ListagemController($table);
        $jobs      = new GamesSystemJobs();
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $jobs->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('order', 'Order', 'order', true, '110px');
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
    
    public function getImagesFromBase($obj)
    {
        $retorno = [];
        foreach($obj as $img){
            $retorno[] = $img->files_id;
        }

        return $retorno;
    }

    public function form($id = 0)
    {
        $mTable     = new GamesSystemJobs();
        $table      = $mTable->getTable();
        
        $game       = new Games();
        $formulario = new FormController();
        $sprites    = new GamesSystemJobsSprites();
        $status     = new GamesSystemJobsStatus();
        $skills     = new GamesSkillsTypes();
        $skillsJob  = new GamesSystemJobsSkillsList();
        $weapons    = new GamesWeaponsCategories();
        $armors     = new GamesArmorsCategories();
        $portraits  = new GamesSystemJobsPortraits();     
        $types      = new GamesSkillsTypes();   
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $info->status = $status->getStatus($id);

        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table . '.description', 'Descrição', 'textarea', $info->description, 6);
        $formulario->setFields($table . '.description_eng', 'Descrição Inglês / Original', 'textarea', $info->description_eng, 6);
        $formulario->createRow();  

        $formulario->setFields($table . '.body', 'Raça', 'editor', $info->body, 12);
        $formulario->createRow();  
        $formulario->setFields($table . '.status', 'Descrição de Status', 'editor', $info->status, 6);
        $formulario->setFields($table . '.requirement', 'Requerimentos', 'editor', $info->requirement, 6);
        $formulario->createRow();  
        $formulario->setFields('games_system_jobs_weapons.games_weapons_categories_id', 'Tipo de Armas', 'multiple', $weapons->getWeaponsCategoriesByJob($info->id), 4);
        $formulario->setList($weapons->getWeaponsCategoriesForTable());
        $formulario->setFields('games_system_jobs_armors.games_armors_categories_id', 'Tipo de Equipamentos', 'multiple', $armors->getArmorsCategoriesByJob($info->id), 4);
        $formulario->setSource('api/gamesArmorsCategories/autocomplete');
        $formulario->setFields('games_system_jobs_skills.games_skills_types_id', 'Tipo de Habilidades', 'multiple', $skills->getSkillsTypesByJob($info->id), 4);
        $formulario->setList($skills->getForTable());
        $formulario->createRow();
        $formulario->setFields('games_system_jobs_skills_list.games_skills_id', 'Lista de Habilidades', 'multiple', $skillsJob->getByJob($info->id), 12);
        $formulario->setSource('api/gamesSkills/autocomplete');
        $formulario->createRow();  
        $formulario->setFields($table . '.img_mini', 'Imagem Miniatura', 'files', [$info->img_mini], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/guias/jobs/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/jobs/{id}/');  
        }        
        $formulario->setMax(1);

        $formulario->setFields($table . '.img_list', 'Imagem Lista', 'files', [$info->img_list], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/guias/jobs/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/jobs/{id}/');  
        }
        $formulario->setMax(1);

        $formulario->setFields($table . '.img_profile', 'Imagem Profile', 'files', [$info->img_profile], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/guias/jobs/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/jobs/{id}/');  
        }
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->setFields('games_system_jobs_portraits.files_id', 'Portraits', 'files', $this->getImagesFromBase($portraits->getByJob($info->id)), 4);
        if($id > 0){
            $formulario->setPath('/guias/jobs/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/jobs/{id}/');  
        }
        $formulario->setMax(100);
        
        $formulario->setFields('games_system_jobs_sprites.files_id', 'Sprites', 'files', $this->getImagesFromBase($sprites->getByJob($info->id)), 4);
        if($id > 0){
            $formulario->setPath('/guias/jobs/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/jobs/{id}/');  
        }        
        $formulario->createRow();
        $formulario->setFields('games_system_jobs_status.move_rate', 'Move Rate', 'text', (isset($info->status) ? $info->status['move_rate'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.jump_rate', 'Jump Rate', 'text', (isset($info->status) ? $info->status['jump_rate'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.speed', 'Speed', 'text', (isset($info->status) ? $info->status['speed'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.physical_evasion_rate', 'P.E.R.', 'text', (isset($info->status) ? $info->status['physical_evasion_rate'] : ''), 2);
        $formulario->setHint("Physical Evasion Rate.");
        $formulario->setFields('games_system_jobs_status.magical_evasion_rate', 'M.E.R.', 'text', (isset($info->status) ? $info->status['magical_evasion_rate'] : ''), 2);
        $formulario->setHint("Magical Evasion Rate.");
        $formulario->createRow();
        $formulario->setFields('games_system_jobs_status.base_attack', 'Base Attack', 'text', (isset($info->status) ? $info->status['base_attack'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.base_magic', 'Base Magic', 'text', (isset($info->status) ? $info->status['base_magic'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.base_HP', 'Base HP', 'text', (isset($info->status) ? $info->status['base_HP'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.base_MP', 'Base MP', 'text', (isset($info->status) ? $info->status['base_MP'] : ''), 2);
        $formulario->createRow();
        $formulario->setFields('games_system_jobs_status.jp_master', 'JP para Materizar', 'text', (isset($info->status) ? $info->status['jp_master'] : ''), 2);
        $formulario->setFields('games_system_jobs_status.jp_master_remake', 'JP para Materizar Remake', 'text', (isset($info->status) ? $info->status['jp_master_remake'] : ''), 2);
        $formulario->createRow();
        $formulario->setFields($table . '.order', 'Order', 'text', $info->order, 2, true);
        $formulario->createRow();
        $formulario->createPanel('Job');
        
        return response()->json($formulario->getJson());
    }

    public function getForAutocomplete()
    {
        $model = new GamesSystemJobs();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
