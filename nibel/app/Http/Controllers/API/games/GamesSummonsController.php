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
use App\GamesSummonsSpecialSkillsList;
use App\GamesSummonsWeapons;
use App\GamesSummonsSkillsStarters;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesSummonsController extends Controller
{
    public function index(){
        $table       = 'games_summons';
        $filtro      = request('filter');
        $campos      = ['games_summons.id', 'games.title as game',  'power', 'games_id', 'games_elements_id', 'name', 'description', 'img_mini', 'img_list', 'img_profile', 'acquire', 'order', 'games_summons.active'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $games   = new Games();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin      ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Summon', 'name', true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $games->getForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('power', 'Poder', 'power', true, '120px');
        $listagem->setListFields('order', 'Ordem', 'order', true, '120px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '120px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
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
        $mTable     = new GamesSummons();
        $table      = $mTable->getTable();

        $game            = new Games();
        $elemento        = new GamesElements();
        $summonsSkills   = new GamesSummonsSkills();
        $summonsSpecialSkills   = new GamesSummonsSpecialSkillsList();
        $summonsLevel    = new GamesSummonsLevel();
        $summonsSkillsS  = new GamesSummonsSkillsStarters();
        $summonsItens    = new GamesSummonsItens();
        $summonsArmors   = new GamesSummonsArmors();
        $summonsWeapons  = new GamesSummonsWeapons();
        $formulario      = new FormController();

        $infoLvl           = $summonsLevel->getBySummon($id);
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 3, true);
        $formulario->setFields($table.'.games_elements_id', 'Elemento', 'select', $elemento->getByIdForTable($info->games_elements_id), 3);
        $formulario->setSource('api/gamesElements/autocomplete');
        $formulario->setFields($table.'.animation_time', 'Tempo', 'text', $info->animation_time, 1);
        $formulario->setPlaceholder("Em segundos...");
        $formulario->setFields($table.'.boost', 'Boost (%)', 'text', $info->boost, 1);
        $formulario->setPlaceholder("percentual...");
        $formulario->setFields($table.'.power', 'Poder', 'text', $info->power, 1);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'editor', $info->description, 6);
        $formulario->setHeight(200);
        $formulario->setFields($table.'.acquire', 'Como Obter', 'editor', $info->acquire, 6);
        $formulario->setHeight(200);
        $formulario->createRow();  
        $formulario->setFields($table.'.img_mini', 'Mini', 'files', [$info->img_mini], 4);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/summons/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/summons/{id}/');  
        }
        $formulario->setFields($table.'.img_list', 'Lista', 'files', [$info->img_list], 4);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/summons/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/summons/{id}/');  
        }
        $formulario->setFields($table.'.img_profile', 'Profile', 'files', [$info->img_profile], 4);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/summons/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/summons/{id}/');  
        }
        $formulario->createRow();
        $formulario->setFields($table.'.ap', 'AP', 'text', $info->ap, 2);
        $formulario->setFields($table.'.ap_note', 'Nota sobre AP', 'text', $info->ap_note, 3);
        $formulario->setFields($table.'.mp_original', 'Custo MP', 'text', $info->mp_original, 2);
        $formulario->setFields($table.'.mp_relearned', 'Custo MP (Reaprendido)', 'text', $info->mp_relearned, 2);
        $formulario->createRow();
        $formulario->setFields('games_summons_itens.games_itens_id', 'Ítens Necessários', 'multiple', $summonsItens->getBySummon($info->id), 4);
        $formulario->setSource('api/gamesItens/autocomplete');
        $formulario->setFields('games_summons_armors.games_armors_id', 'Armaduras Necessárias', 'multiple', $summonsArmors->getBySummon($info->id), 4);
        $formulario->setSource('api/gamesArmors/autocomplete');
        $formulario->setFields('games_summons_weapons.games_weapons_id', 'Armas Necessárias', 'multiple', $summonsWeapons->getBySummon($info->id), 4);
        $formulario->setSource('api/gamesWeapons/autocomplete');
        $formulario->createRow();
        $formulario->setFields('games_summons_skills.games_skills_id', 'Habilidades', 'multiple', $summonsSkills->getBySummon($info->id), 12);
        $formulario->setSource('api/gamesSkills/autocomplete');
        $formulario->createRow();
        $formulario->setFields('games_summons_skills_starters.games_skills_id', 'Habilidades Iniciais Completas', 'multiple', $summonsSkillsS->getBySummon($info->id), 12);
        $formulario->setSource('api/gamesSkills/autocomplete');
        $formulario->createRow();
        // $formulario->setFields('games_summons_special_skills_list.games_summons_special_skills_id', 'Habilidades Especiais', 'multiple', $summonsSpecialSkills->getBySummon($info->id), 12);
        // $formulario->setSource('api/gamesSummonsSpecialSkills/autocomplete');
        // $formulario->createRow();
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 1, true);
        $formulario->setFields($table.'.level_label', 'Label para Level', 'text', $info->level_label, 3);
        $formulario->setFields($table.'.show_ap_skills_list', 'Mostrar AP em habilidades', 'bool', $info->show_ap_skills_list, 3);
        $formulario->createRow();
        $formulario->setFields($table.'.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Summon');
        $sub = 0;
        for ($x = 0; $x <= 10; $x++) {
            $formulario->setFields('games_summons_level.level[' . $x . ']', 'Level', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->level : ''), 'auto');
            $formulario->setFields('games_summons_level.hp[' . $x . ']', 'HP', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->hp : ''), 'auto');
            $formulario->setFields('games_summons_level.mp[' . $x . ']', 'MP', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->mp : ''), 'auto');
            $formulario->setFields('games_summons_level.str[' . $x . ']', 'Str', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->str : ''), 'auto');
            $formulario->setFields('games_summons_level.defense[' . $x . ']', 'Def', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->defense : ''), 'auto');
            $formulario->setFields('games_summons_level.magic[' . $x . ']', 'Mag', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->magic : ''), 'auto');
            $formulario->setFields('games_summons_level.magic_defense[' . $x . ']', 'Mag Def', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->magic_defense : ''), 'auto');
            $formulario->setFields('games_summons_level.agility[' . $x . ']', 'Agility', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->agility : ''), 'auto');
            $formulario->setFields('games_summons_level.luck[' . $x . ']', 'Lck', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->luck : ''), 'auto');
            $formulario->setFields('games_summons_level.evasion[' . $x . ']', 'Evd', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->evasion : ''), 'auto');
            $formulario->setFields('games_summons_level.accuracy[' . $x . ']', 'Accuracy', 'text', (isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level == 1 || $infoLvl[$x - $sub]->level <= ($x*10)) ? $infoLvl[$x - $sub]->accuracy : ''), 'auto');
            $formulario->createGroupRow();
            
            if($x === 0){
                $formulario->createGroup('Level 1 - 9');
            }else{
                if(($x * 10) == 100){
                    $formulario->createGroup('Level 100');
                }else{
                    $formulario->createGroup('Level ' . ($x * 10) . ' - ' . (($x * 10) + 9));
                }
            }
            if(isset($infoLvl[$x - $sub]) && ($infoLvl[$x - $sub]->level > 1 && $infoLvl[$x - $sub]->level > ($x*10))){
                $sub++;
            }
        }
        $formulario->createPanel('Status por Level');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesSummons();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
