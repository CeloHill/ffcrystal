<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesArmors;
use App\Games;
use App\GamesArmorsCompatibility;
use App\GamesArmorsStarters;
use App\GamesArmorsBuy;
use App\GamesArmorsFind;
use App\GamesSkills;
use App\GamesMagics;
use App\GamesArmorsSkills;
use App\GamesArmorsMagics;
use App\GamesArmorsCategories;
use App\GamesCharacters;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use Illuminate\Http\Request;

class GamesArmorsController extends Controller
{
    public function index(){
        $table       = 'games_armors';
        $filtro      = request('filter');
        $campos      = ['games_armors.id', 'games_armors_categories.title as category', 'games.title as game', 'files.folder', 'files.title', 'magic_evade', 'games_armors.icon', 'strength', 'magic', 'evade', 'magic_evade', 'games_id', 'name', 'games_armors.description', 'defense', 'defense_percent', 'magic_defense', 'magic_defense_percent', 'price'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];
        $join        = [['files', 'files.id', '=', 'games_armors.icon'], ['games_armors_categories', 'games_armors.games_armors_categories_id', '=', 'games_armors_categories.id']];

        $armors   = new GamesArmors();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin      ($leftJoin);
        $listagem->setRightJoin ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setEditables ([$table . '.defense', $table . '.evade', $table . '.magic', $table . '.strength', $table . '.price']);
        // $listagem->setListFields('name', 'Armadura', ['name','description', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('name', 'Armadura', ['name', 'category', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '200px', ['list' => $armors->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('defense', 'Def', 'defense', true); 
        $listagem->setListFields('evade', 'Eva', 'evade', true);
        $listagem->setListFields('magic', 'Mag', 'magic', true);
        $listagem->setListFields('strength', 'Str', 'strength', true);
        $listagem->setListFields('price', 'Preço', 'price', true);
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'clone', 'delete'], false, '140px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['game'])){
                $where['game'] = ['where' => [$table . '.games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }

    // public function deleteFiles($armor, $file, $field)
    // {
    //     $dbField = explode('.', $field);
    //     $armors   = new GamesArmors();  
    //     $file = $armors->getData($armor);
    //     $file->{$dbField[1]} = '';
    //     $file->save(); 
    //     return response()->json($dbField);
    // }
    
    public function clone(Request $request)
    {
        $armors   = new GamesArmors();        
        $copied = $armors->getData($request['id']);

        $armors->acquire = $copied->acquire;
        $armors->defense = $copied->defense;
        $armors->defense_percent = $copied->defense_percent;
        $armors->description = $copied->description;
        $armors->description_eng = $copied->description_eng;
        $armors->effect = $copied->effect;
        $armors->effect_eng = $copied->effect_eng;
        $armors->elemental_absorved = $copied->elemental_absorved;
        $armors->elemental_boost = $copied->elemental_boost;
        $armors->elemental_halved = $copied->elemental_halved;
        $armors->elemental_nullify = $copied->elemental_nullify;
        $armors->evade = $copied->evade;
        $armors->games_armors_categories_id = $copied->games_armors_categories_id;
        $armors->games_id = $copied->games_id;
        $armors->growth = $copied->growth;
        $armors->icon = 0;
        $armors->image = 0;
        $armors->magic = $copied->magic;
        $armors->magic_defense = $copied->magic_defense;
        $armors->magic_defense_percent = $copied->magic_defense_percent;
        $armors->magic_evade = $copied->magic_evade;
        $armors->materia_slots = $copied->materia_slots;
        $armors->name = $copied->name . " [Clone]";
        $armors->price = $copied->price;
        $armors->purchase_note = $copied->purchase_note;
        $armors->speed = $copied->speed;
        $armors->spirit = $copied->spirit;
        $armors->strength = $copied->strength;
        $armors->save(); 

        //copia locais de compra
        $armorsBuy = new GamesArmorsBuy();
        $copiedBuy = $armorsBuy->getDataByArmor($request['id']);
        
        foreach($copiedBuy as $buy){
            $armorsBuyInsert = new GamesArmorsBuy();
            $armorsBuyInsert->games_armors_id = $armors->id;
            $armorsBuyInsert->games_locations_id = $buy->games_locations_id;
            $armorsBuyInsert->save();
        }

        //copia personagens compatíveis
        $armorsCompatibility = new GamesArmorsCompatibility();
        $copiedCompatibility = $armorsCompatibility->getDataByArmor($request['id']);
        
        foreach($copiedCompatibility as $compatibility){
            $armorsCompatibilityInsert = new GamesArmorsCompatibility();
            $armorsCompatibilityInsert->games_armors_id = $armors->id;
            $armorsCompatibilityInsert->games_characters_id = $compatibility->games_characters_id;
            $armorsCompatibilityInsert->save();
        }

        //copia skills relacionadas
        $armorsSkills = new GamesArmorsSkills();
        $copiedSkills = $armorsSkills->getDataByArmor($request['id']);
        
        foreach($copiedSkills as $skill){
            $armorsSkillsInsert = new GamesArmorsSkills();
            $armorsSkillsInsert->games_armors_id = $armors->id;
            $armorsSkillsInsert->games_skills_id = $skill->games_skills_id;
            $armorsSkillsInsert->save();
        }

        //copia magias relacionadas
        $armorsMagics = new GamesArmorsMagics();
        $copiedMagics = $armorsMagics->getDataByArmor($request['id']);
        foreach($copiedMagics as $magic){
            $armorsMagicsInsert = new GamesArmorsMagics();
            $armorsMagicsInsert->games_armors_id = $armors->id;
            $armorsMagicsInsert->games_magics_id = $magic->games_magics_id;
            $armorsMagicsInsert->save();
        }

        //copia personagens iniciais relacionadas
        $armorsChars = new GamesArmorsStarters();
        $copiedChars = $armorsChars->getDataByArmor($request['id']);
        
        foreach($copiedChars as $char){
            $armorsCharsInsert = new GamesArmorsStarters();
            $armorsCharsInsert->games_armors_id = $armors->id;
            $armorsCharsInsert->games_characters_id = $char->games_characters_id;
            $armorsCharsInsert->save();
        }

        return response()->json($armors);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesArmors();
        $table      = $mTable->getTable();

        $game          = new Games();
        $compatibility = new GamesArmorsCompatibility();
        $starters      = new GamesArmorsStarters();
        $armorsBuy     = new GamesArmorsBuy();
        $armorsFind    = new GamesArmorsFind();
        $characters    = new GamesCharacters();
        $Skills        = new GamesSkills();
        $Magics        = new GamesMagics();
        $armorsTypes   = new GamesArmorsCategories();
        $armorsSkills  = new GamesArmorsSkills();
        $armorsMagics  = new GamesArmorsMagics();
        $formulario    = new FormController();
        $formulario->builder(true);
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
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 4, true);
        $formulario->setFields($table.'.games_armors_categories_id', 'Categoria', 'select', $armorsTypes->getForSelect($info->games_armors_categories_id, true), 4);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_armors_categories_id'], 'fas fa-thumbtack');
        $formulario->setList($armorsTypes->getForTable());
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 6, false);
        $formulario->setFields($table.'.description_eng', 'Descrição em inglês', 'textarea', $info->description_eng, 6, false);
        $formulario->createRow();  
        $formulario->setFields($table.'.effect', 'Efeito', 'textarea', $info->effect, 6, false);
        $formulario->setFields($table.'.effect_eng', 'Efeito em inglês', 'textarea', $info->effect_eng, 6, false);
        $formulario->createRow();  
        $formulario->setFields('games_armors_compatibility.games_characters_id', 'Compatibilidade', 'multiple', $compatibility->getByArmor($info->id), 6);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => 'games_armors_compatibility.games_characters_id'], 'fas fa-thumbtack');
        $formulario->setList($characters->getCharactersForTable(true, $info->games_id));
        $formulario->setFields('games_armors_starters.games_characters_id', 'Inicialmente Equipado com', 'multiple', $starters->getByArmor($info->id), 6);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => 'games_armors_starters.games_characters_id'], 'fas fa-thumbtack');
        $formulario->setList($characters->getCharactersForTable(true, $info->games_id));
        $formulario->createRow();  
        $formulario->setFields('games_armors_magics.games_magics_id', 'Magias', 'multiple', $armorsMagics->getByArmor($info->id), 6);
        $formulario->setList($Magics->getForTable($info->games_id));
        $formulario->setFields('games_armors_skills.games_skills_id', 'Habilidades', 'multiple', $armorsSkills->getByArmor($info->id), 6);
        $formulario->setList($Skills->getForTable($info->games_id));
        $formulario->createRow();
        $formulario->setFields('games_armors_buy.games_locations_id', 'Onde Comprar', 'multiple', $armorsBuy->getByArmor($info->id), 6);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesLocations/autocomplete');
        }
        $formulario->setFields('games_armors_find.games_locations_id', 'Onde Encontrar', 'multiple', $armorsFind->getByArmor($info->id), 6);
        if(!empty($info->games_id)){
            $formulario->setSource('api/gamesLocations/autocomplete/' . $info->games_id);
        }else{
            $formulario->setSource('api/gamesLocations/autocomplete');
        }
        $formulario->createRow();    
        $formulario->setFields($table.'.purchase_note', 'Observações de Compra', 'editor', $info->purchase_note, 6, false);
        $formulario->setHeight(200);
        $formulario->setFields($table.'.acquire', 'Como adquirir', 'editor', htmlspecialchars_decode($info->acquire), 6, false);
        $formulario->setHeight(200);
        $formulario->createRow();
        $formulario->setFields($table.'.defense', 'Def', 'number', $info->defense, 'auto');
        $formulario->setFields($table.'.defense_percent', 'Def%', 'number', $info->defense_percent, 'auto');
        $formulario->setFields($table.'.magic_defense', 'DMag', 'number', $info->magic_defense, 'auto');
        $formulario->setFields($table.'.magic_defense_percent', 'DMag%', 'number', $info->magic_defense_percent, 'auto');  
        $formulario->setFields($table.'.evade', 'Eva', 'number', $info->evade, 'auto');  
        $formulario->setFields($table.'.magic_evade', 'MEva', 'number', $info->magic_evade, 'auto');  
        $formulario->setFields($table.'.magic', 'Mag', 'number', $info->magic, 'auto');
        $formulario->setFields($table.'.strength', 'Str', 'number', $info->strength, 'auto');
        $formulario->setFields($table.'.speed', 'Spd', 'number', $info->speed, 'auto');
        $formulario->setFields($table.'.spirit', 'Spr', 'number', $info->spirit, 'auto');  
        $formulario->createRow();  
        $formulario->setFields($table.'.elemental_boost', 'Elementos Melhorados', 'autocomplete', $info->elemental_boost, 3);
        $formulario->setList($elements);
        $formulario->setFields($table.'.elemental_halved', 'Elementos Reduzido', 'autocomplete', $info->elemental_halved, 3);
        $formulario->setList($elements);
        $formulario->setFields($table.'.elemental_nullify', 'Elementos Anulado', 'autocomplete', $info->elemental_nullify, 3);
        $formulario->setList($elements);
        $formulario->setFields($table.'.elemental_absorved', 'Elementos Absorvidos', 'autocomplete', $info->elemental_absorved, 3);  
        $formulario->setList($elements);
        $formulario->createRow();  
        $formulario->setFields($table.'.icon', 'Ícone', 'files', [$info->icon], 6);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table.'.icon'], 'fas fa-thumbtack');
        if($id > 0){
            $formulario->setPath('/guias/armaduras/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/armaduras/{id}/');  
        }        
        $formulario->setFields($table.'.materia_slots', 'Materia Slots', 'text', $info->materia_slots, 3);
        $formulario->setHint("Exemplo: 2,2,1 <br> Usado em Final Fantasy VII");
        $formulario->setFields($table.'.growth', 'Crescimento AP', 'text', $info->growth, 3);
        $formulario->setMax(1);
        $formulario->createRow();  
        $formulario->setFields($table.'.image', 'Imagem', 'files', [$info->image], 6);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table.'.image'], 'fas fa-thumbtack');
        if($id > 0){
            $formulario->setPath('/guias/armaduras/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/armaduras/{id}/');  
        }        
        $formulario->createRow(); 
        $formulario->setFields($table.'.price', 'Preço', 'text', $info->price, 3);  
        $formulario->createRow();  

        $formulario->createPanel('Armadura');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete($game = 0)
    {
        $model = new GamesArmors();
        $games = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
