<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesEnemies;
use App\GamesEnemiesTypes;
use App\GamesEnemiesLocations;
use App\GamesEnemiesAccessoriesDrop;
use App\GamesEnemiesAccessoriesMorph;
use App\GamesEnemiesAccessoriesSteal;
use App\GamesEnemiesArmorsDrop;
use App\GamesEnemiesArmorsMorph;
use App\GamesEnemiesArmorsSteal;
use App\GamesEnemiesItensDrop;
use App\GamesEnemiesItensMorph;
use App\GamesEnemiesItensSteal;
use App\GamesEnemiesWeaponsDrop;
use App\GamesEnemiesWeaponsMorph;
use App\GamesEnemiesWeaponsSteal;
use App\GamesEnemiesLevel;
use App\GamesEnemiesLevelItensSteal;
use App\GamesEnemiesLevelItensDrop;
use App\GamesEnemiesLevelSummonsDraw;
use App\GamesEnemiesLevelMagicsDraw;
use App\GamesEnemiesCategories;
use App\GamesEnemiesCategoriesList;
use App\Games;
use App\GamesLocations;
use App\GamesSkills;
use App\GamesMagics;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesEnemiesController extends Controller
{

    public function index(){
        $table       = 'games_enemies';
        $filtro      = request('filter');
        $campos      = ['games_enemies.id', 'games.title as game', 'games_id', 'games_enemies_types.title as type', 'name', 'image', 'level', 'level_formula', 'hp', 'mp', 'attack', 'magic_attack', 'defense', 'magic_defense', 'dexterity', 'percentual_defense', 'luck', 'attacks', 'absorbs', 'block', 'resist', 'vulnerable', 'imune', 'exp', 'ap', 'gil', 'observacao'];
        $join        = [['games_enemies_types', 'games_enemies_types_id', '=', 'games_enemies_types.id']];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $enemies  = new GamesEnemies();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setJoin      ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Inimigo', ['name', 'type'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $enemies->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('level', 'LVL', 'level', true);
        $listagem->setListFields('ap', 'AP', 'ap', true);
        $listagem->setListFields('gil', 'Gil', 'gil', true);
        $listagem->setListFields('exp', 'EXP', 'exp', true);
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

    public function getForAutocomplete()
    {
        $model = new GamesEnemies();
        $enemies = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($enemies as $enemy) {
            $retorno[] = array('code' => $enemy->code, 'label' => $enemy->label);
        }

        return response()->json($retorno);
    }

    public function form($id = 0)
    {
        $mTable     = new GamesEnemies();
        $table      = $mTable->getTable();

        $game              = new Games();
        $Types             = new GamesEnemiesTypes();
        $categoriesL       = new GamesEnemiesCategories();
        $categories        = new GamesEnemiesCategoriesList();
        $enemiesLocations  = new GamesEnemiesLocations();
        $eAccessoriesDrop  = new GamesEnemiesAccessoriesDrop();
        $eAccessoriesMorph = new GamesEnemiesAccessoriesMorph();
        $eAccessoriesSteal = new GamesEnemiesAccessoriesSteal();
        $eArmorsDrop       = new GamesEnemiesArmorsDrop();
        $eArmorsMorph      = new GamesEnemiesArmorsMorph();
        $eArmorsSteal      = new GamesEnemiesArmorsSteal();
        $eItensDrop        = new GamesEnemiesItensDrop();
        $eItensMorph       = new GamesEnemiesItensMorph();
        $eItensSteal       = new GamesEnemiesItensSteal();
        $eWeaponsDrop      = new GamesEnemiesWeaponsDrop();
        $eWeaponsMorph     = new GamesEnemiesWeaponsMorph();
        $eWeaponsSteal     = new GamesEnemiesWeaponsSteal();
        $eStatusLevel      = new GamesEnemiesLevel();
        $itens             = new GamesEnemiesLevelItensDrop();
        $itensSteal        = new GamesEnemiesLevelItensSteal();
        $summonsDraw       = new GamesEnemiesLevelSummonsDraw();
        $magicsDraw        = new GamesEnemiesLevelMagicsDraw();
        $locations         = new GamesLocations();
        $Skills            = new GamesSkills();
        $Magics            = new GamesMagics();
        $infoLvl           = $eStatusLevel->getByEnemy($id);
        $elements = [
            [
                "code" => '{{IMGELEMENT:HOLY}}',
                "label" => "Holy"
            ],
            [
                "code" => '{{IMGELEMENT:EARTH}}',
                "label" => "Earth"
            ],
            [
                "code" => '{{IMGELEMENT:FIRE}}',
                "label" => "Fire"
            ],
            [
                "code" => '{{IMGELEMENT:WATER}}',
                "label" => "Water"
            ],
            [
                "code" => '{{IMGELEMENT:ICE}}',
                "label" => "Ice"
            ],
            [
                "code" => '{{IMGELEMENT:SHADOW}}',
                "label" => "Shadow"
            ],
            [
                "code" => '{{IMGELEMENT:THUNDER}}',
                "label" => "Thunder"
            ],
            [
                "code" => '{{IMGELEMENT:WIND}}',
                "label" => "Wind"
            ]
        ];

        // foreach($infoLvl as $level){
        //     print_r($level);
        // }

        $formulario        = new FormController();
        $formulario->builder(true, 2);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.name', 'Título', 'text', $info->name, 3, true);
        $formulario->setFields($table . '.games_enemies_types_id', 'Tipo', 'select', $Types->getEnemiesTypesById($info->games_enemies_types_id), 3, true);
        $formulario->setList($Types->getEnemiesTypesForTable());
        $formulario->setFields('games_enemies_categories_list.games_enemies_categories_id', 'Categorias', 'multiple', $categories->getByEnemy($info->id), 3, false);
        $formulario->setList($categoriesL->getEnemiesCategoriesForTable());
        $formulario->createRow();  
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/inimigos/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/inimigos/{id}/');  
        }
        $formulario->setFields($table.'.icon', 'Ícone', 'files', [$info->icon], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/inimigos/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/inimigos/{id}/');  
        }
        $formulario->setFields('games_enemies_locations.games_locations_id', 'Onde encontrar', 'multiple', $enemiesLocations->getByEnemy($info->id), 3);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesLocations/autocomplete');
        }     
        $formulario->setFields($table . '.monsterArena', 'Monster Arena', 'multiple', $locations->getLocationsById($info->monsterArena), 3);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesLocations/autocomplete');
        }     
        $formulario->setMicropanel('games_locations');
        $formulario->createRow();  
        $formulario->setFields($table . '.attacks', 'Lista de Habilidades', 'text', $info->attacks, 4);
        $formulario->setFields($table . '.absorbs', 'Elementos Absorvidos', 'autocomplete', $info->absorbs, 4);
        $formulario->setList($elements);
        $formulario->setFields($table . '.block', 'Elementos Bloqueados', 'autocomplete', $info->block, 4);
        $formulario->setList($elements);
        $formulario->createRow();  
        $formulario->setFields($table . '.resist', 'Elementos Resistidos', 'autocomplete', $info->resist, 4);
        $formulario->setList($elements);
        $formulario->setFields($table . '.vulnerable', 'Elementos Vulneráveis', 'autocomplete', $info->vulnerable, 4);
        $formulario->setList($elements);
        $formulario->setFields($table . '.imune', 'Elementos Imunes', 'text', $info->imune, 4);
        $formulario->createRow();  
        $formulario->setFields($table . '.drop_card', 'Carta Dropada', 'text', $info->drop_card, 4);
        $formulario->setFields($table . '.games_magics_id', 'Magia Inimiga (Eat)', 'select', $Magics->getByIdForTable($info->games_magics_id), 4);
        $formulario->setList($Magics->getForTable($info->games_id));
        $formulario->setFields($table . '.games_skills_id', 'Habilidade Inimiga (Eat)', 'select', $Skills->getByIdForTable($info->games_skills_id), 4);
        $formulario->setList($Skills->getForTable($info->games_id));
        $formulario->createRow();  
        $formulario->setFields($table . '.scan_pt', 'Scan (BR-PT)', 'textarea', $info->scan_pt, 6);
        $formulario->setFields($table . '.scan_en', 'Scan (EN)', 'textarea', $info->scan_en, 6);
        $formulario->createRow();  
        $formulario->setFields($table . '.sensor_pt', 'Sensor (BR-PT)', 'textarea', $info->sensor_pt, 6);
        $formulario->setFields($table . '.sensor_en', 'Sensor (EN)', 'textarea', $info->sensor_en, 6);
        $formulario->createRow();  
        $formulario->setFields($table . '.observacao', 'Observação', 'textarea', $info->observacao, 6);
        $formulario->setFields($table . '.bribe', 'Bribe', 'textarea', $info->bribe, 6);
        $formulario->createRow();  

        $formulario->createPanel('Inimigo');

        $formulario->setFields($table . '.level', 'Level', 'text', $info->level, 'auto');
        $formulario->setFields($table . '.hp', 'HP', 'text', $info->hp, 'auto');
        $formulario->setFields($table . '.ap', 'Overkill HP', 'text', $info->overkillHp, 'auto');
        $formulario->setFields($table . '.mp', 'MP', 'text', $info->mp, 'auto');
        $formulario->setFields($table . '.attack', 'Attack', 'text', $info->attack, 'auto');
        $formulario->setFields($table . '.magic_attack', 'Mag. Atk', 'text', $info->magic_attack, 'auto');
        $formulario->setFields($table . '.speed', 'Speed', 'text', $info->speed, 'auto');
        $formulario->createRow();  
        $formulario->setFields($table . '.strength', 'Strength', 'text', $info->strength, 'auto');
        $formulario->setFields($table . '.defense', 'Defense', 'text', $info->defense, 'auto');
        $formulario->setFields($table . '.percentual_defense', 'Defense %', 'text', $info->percentual_defense, 'auto');
        $formulario->setFields($table . '.magic_defense', 'Mag. Defense', 'text', $info->defense, 'auto');
        $formulario->setFields($table . '.luck', 'Luck', 'text', $info->luck, 'auto');
        $formulario->setFields($table . '.evasion', 'Evade', 'text', $info->evasion, 'auto');
        $formulario->setFields($table . '.mag_evasion', 'Mag. Evade', 'text', $info->mag_evasion, 'auto');
        $formulario->createRow();  
        $formulario->setFields($table . '.spirit', 'Spirit', 'text', $info->spirit, 'auto');
        $formulario->setFields($table . '.exp', 'Experiência', 'text', $info->exp, 'auto');
        $formulario->setHint("Pontos de Experiência (EXP) que os personagens recebem ao derrotar este inimigo.");
        $formulario->setFields($table . '.ap', 'AP', 'text', $info->ap, 'auto');
        $formulario->setHint("Pontos de Habilidades (AP - Ability Points) que os personagens recebem ao derrotar este inimigo.");
        $formulario->setFields($table . '.overkillAp', 'Overkill AP', 'text', $info->overkillAp, 'auto');
        $formulario->setFields($table . '.gil', 'GIL', 'text', $info->gil, 'auto');
        $formulario->setHint("GIL, GOLD, dinheiros que os personagens recebem ao derrotar este inimigo.");
        $formulario->setFields($table . '.move', 'Move', 'text', $info->move, 'auto');
        $formulario->setHint("Movimentos horizontais que o personagem pode fazer.");
        $formulario->setFields($table . '.jump', 'Jump', 'text', $info->jump, 'auto');
        $formulario->setHint("Movimentos verticais que o personagem pode fazer.");
        $formulario->createRow();  
        $formulario->setFields($table . '.level_formula', 'Fórmula para Level UP', 'text', $info->level_formula, 'auto');
        $formulario->setHint("Lógica para evolução do inimigo.");
        $formulario->createRow();  

        $formulario->createPanel('Status Geral');
        $formulario->setFields('games_enemies_accessories_drop.games_accessories_id', 'Acessório Drop', 'multiple', $eAccessoriesDrop->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesAccessories/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesAccessories/autocomplete');
        }   
        $formulario->setFields('games_enemies_accessories_morph.games_accessories_id', 'Acessório Morph', 'multiple', $eAccessoriesMorph->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesAccessories/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesAccessories/autocomplete');
        }       
        $formulario->setFields('games_enemies_accessories_steal.games_accessories_id', 'Acessório Steal', 'multiple', $eAccessoriesSteal->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesAccessories/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesAccessories/autocomplete');
        }        
        $formulario->createRow();  

        $formulario->setFields('games_enemies_armors_drop.games_armors_id', 'Armaduras Drop', 'multiple', $eArmorsDrop->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesArmors/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesArmors/autocomplete');
        }         
        $formulario->setFields('games_enemies_armors_morph.games_armors_id', 'Armaduras Morph', 'multiple', $eArmorsMorph->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesArmors/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesArmors/autocomplete');
        }          
        $formulario->setFields('games_enemies_armors_steal.games_armors_id', 'Armaduras Steal', 'multiple', $eArmorsSteal->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesArmors/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesArmors/autocomplete');
        }          
        $formulario->createRow();  

        $formulario->setFields('games_enemies_itens_drop.games_itens_id', 'Ítens Drop', 'multiple', $eItensDrop->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesItens/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesItens/autocomplete');
        }           
        $formulario->setFields('games_enemies_itens_morph.games_itens_id', 'Ítens Morph', 'multiple', $eItensMorph->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesItens/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesItens/autocomplete');
        }            
        $formulario->setFields('games_enemies_itens_steal.games_itens_id', 'Ítens Steal', 'multiple', $eItensSteal->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesItens/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesItens/autocomplete');
        }          
        $formulario->createRow();  

        $formulario->setFields('games_enemies_weapons_drop.games_weapons_id', 'Armas Drop', 'multiple', $eWeaponsDrop->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesWeapons/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesWeapons/autocomplete');
        }           
        $formulario->setFields('games_enemies_weapons_morph.games_weapons_id', 'Armas Morph', 'multiple', $eWeaponsMorph->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesWeapons/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesWeapons/autocomplete');
        }                  
        $formulario->setFields('games_enemies_weapons_steal.games_weapons_id', 'Armas Steal', 'multiple', $eWeaponsSteal->getByEnemy($info->id), 4);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesWeapons/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesWeapons/autocomplete');
        }                
        $formulario->createRow();  
        $formulario->createPanel('Drop, Morph e Steal');
        

        for ($x = 0; $x <= 10; $x++) {
            $formulario->setFields('games_enemies_level.level[' . $x . ']', 'Level', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->level : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.hp[' . $x . ']', 'HP', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->hp : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.mp[' . $x . ']', 'MP', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->mp : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.str[' . $x . ']', 'STR', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->str : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.vit[' . $x . ']', 'VIT', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->vit : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.mag[' . $x . ']', 'MAG', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->mag : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.spr[' . $x . ']', 'SPR', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->spr : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.spd[' . $x . ']', 'SPD', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->spd : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.eva[' . $x . ']', 'EVA', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->eva : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.exp[' . $x . ']', 'EXP', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->exp : ''), 1);
            $formulario->setSameRegister(true);
            $formulario->setFields('games_enemies_level.devour[' . $x . ']', 'Devour', 'text', (isset($infoLvl[$x]) ? $infoLvl[$x]->devour : ''), 2);
            $formulario->setSameRegister(true);
            // $formulario->createRow(); 
            $formulario->createGroupRow();
            $formulario->setFields('games_enemies_level_itens_drop.games_itens_id[' . $x . ']', 'Ítens Drop', 'multiple', $itens->getByLevelId((isset($infoLvl[$x]) ? $infoLvl[$x]->id : '')), 3);
            $formulario->setSource('api/gamesItens/autocomplete');
            if($x === 0){
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', 1]);
            }else{
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', ($x * 10)]);
            }
            
            $formulario->setFields('games_enemies_level_itens_steal.games_itens_id[' . $x . ']', 'Ítens Steal', 'multiple', $itensSteal->getByLevelId((isset($infoLvl[$x]) ? $infoLvl[$x]->id : '')), 3);
            $formulario->setSource('api/gamesItens/autocomplete');
            if($x === 0){
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', 1]);
            }else{
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', ($x * 10)]);
            }

            $formulario->setFields('games_enemies_level_magics_draw.games_magics_id[' . $x . ']', 'Magics Draw', 'multiple', $magicsDraw->getByLevelId((isset($infoLvl[$x]) ? $infoLvl[$x]->id : '')), 3);
            $formulario->setSource('api/gamesMagics/autocomplete');
            if($x === 0){
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', 1]);
            }else{
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', ($x * 10)]);
            }

            $formulario->setFields('games_enemies_level_summons_draw.games_summons_id[' . $x . ']', 'Summons Draw', 'multiple', $summonsDraw->getByLevelId((isset($infoLvl[$x]) ? $infoLvl[$x]->id : '')), 3);
            $formulario->setSource('api/gamesSummons/autocomplete');
            if($x === 0){
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', 1]);
            }else{
                $formulario->setEK('games_enemies_level_id', ['GamesEnemiesLevel', 'getLastId', ($x * 10)]);
            }

            // $formulario->setFields('games_enemies_level_itens_drop.games_itens_id[' . $x . ']', 'Ítens Drop', 'text', print_r($itens->getByLevelId($infoLvl[$x]->id)), 4);
            $formulario->createGroupRow();
            if($x === 0){
                $formulario->createGroup('Level 1');
            }else{
                $formulario->createGroup('Level ' . ($x * 10));
            }
        }
        $formulario->createPanel('Status por level');
        $formulario->createPanel('Propriedades de Status');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);

        return response()->json($formulario->getJson());
    }

}
