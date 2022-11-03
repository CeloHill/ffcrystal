<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesWeaponsCategories;
use App\GamesWeapons;
use App\GamesWeaponsBuy;
use App\GamesWeaponsFind;
use App\GamesWeaponsSkills;
use App\GamesWeaponsMagics;
use App\GamesSkills;
use App\GamesMagics;
use App\GamesCharacters;
use App\GamesElements;
use App\GamesWeaponsStatus;
use App\Games;
use App\GamesWeaponsCharacters;
use App\GamesWeaponsItens;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesWeaponsController extends Controller
{
    public function index(){
        $table       = 'games_weapons';
        $filtro      = request('filter');
        $campos      = ['games_weapons.id', 'games.title as game', 'games_id', 'games_weapons_categories.title as category', 'games_weapons_categories_id', 'games_weapons.title', 'img', 'price', 'attack', 'attack_percent', 'acquire', 'order'];
        $join        = [['games_weapons_categories', 'games_weapons_categories_id', '=', 'games_weapons_categories.id']];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];

        $weapons     = new GamesWeapons();
        $listagem    = new ListagemController($table);
        $listagem->setJoin      ($join);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setFields    ($campos);
        $listagem->setEditables ([$table . '.order', $table . '.price', $table . '.attack']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', ['title', 'category'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '200px', ['list' => $weapons->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields($table . '.attack', 'Ataque', 'attack', true, '110px');
        $listagem->setListFields($table . '.price', 'Preço', 'price', true, '110px');
        $listagem->setListFields($table . '.order', 'Ordem', 'order', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    // ['orWhere'  => [$table . '.title_eng', 'LIKE', $filtro['search'] . '%']],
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
    
    public function form($id = 0)
    {
        $mTable     = new GamesWeapons();
        $table      = $mTable->getTable();

        $game          = new Games();
        $weaponsBuy    = new GamesWeaponsBuy();
        $weaponsFind   = new GamesWeaponsFind();
        $weaponsChars  = new GamesWeaponsCharacters();
        $weaponsSkills = new GamesWeaponsSkills();
        $weaponsItens  = new GamesWeaponsItens();
        $status        = new GamesWeaponsStatus();
        $weaponsMagics = new GamesWeaponsMagics();
        $characters    = new GamesCharacters();
        $Elements      = new GamesElements();
        $Skills        = new GamesSkills();
        $Magics        = new GamesMagics();
        $categories    = new GamesWeaponsCategories();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $infoStatus = null;
        if($id > 0){
            $infoStatus = $status->getByWeapon($id);
        }
        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 4, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.title', 'Arma', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.games_weapons_categories_id', 'Tipo de Armamento', 'select', $categories->getWeaponsCategoriesById($info->games_weapons_categories_id), 4, true);
        $formulario->setList($categories->getWeaponsCategoriesForTable());
        $formulario->setMicropanel('games_weapons_categories');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_weapons_categories_id'], 'fas fa-thumbtack');
        $formulario->createRow();
        $formulario->setFields($table.'.games_elements_id', 'Elemento', 'select', $info->games_elements_id, 4);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_elements_id'], 'fas fa-thumbtack');
        $formulario->setList($Elements->getForTable());
        $formulario->setFields('games_weapons_characters.games_characters_id', 'Personagens', 'multiple', $weaponsChars->getByWeapon($info->id), 4);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => 'games_weapons_characters.games_characters_id'], 'fas fa-thumbtack');
        $formulario->setFields('games_weapons_itens.games_itens_id', 'Itens Necessários', 'multiple', $weaponsItens->getByWeapon($info->id), 4);
        $formulario->setSource('api/gamesItens/autocomplete');
        $formulario->createRow();
        $formulario->setFields($table.'.charge_time', 'Charge Time', 'text', $info->charge_time, 2);
        $formulario->setFields($table.'.combo_rate', 'Frequência de Combo', 'text', $info->combo_rate, 2);
        $formulario->setFields($table.'.metal', 'Metal', 'text', $info->metal, 2);
        $formulario->setFields($table.'.speed', 'Velocidade', 'text', $info->speed, 2);
        $formulario->setFields($table.'.vit', 'Vitalidade', 'text', $info->vit, 2);
        $formulario->setFields($table.'.magic', 'Magia', 'text', $info->magic, 2);
        $formulario->createRow();
        $formulario->setFields($table.'.description', 'Descrição', 'editor', htmlspecialchars_decode($info->description), 6, false);
        $formulario->setFields($table.'.description_eng', 'Descrição em Inglês', 'editor', $info->description_eng, 6, false);
        $formulario->createRow();  
        $formulario->setFields($table.'.profile', 'Profile', 'editor', htmlspecialchars_decode($info->profile), 6, false);
        $formulario->setFields($table.'.profile_eng', 'Profile em Inglês', 'editor', $info->profile_eng, 6, false);
        $formulario->createRow();  
        $formulario->setFields('games_weapons_buy.games_locations_id', 'Onde Comprar', 'multiple', $weaponsBuy->getByWeapon($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setMicropanel('games_locations');
        $formulario->setFields('games_weapons_find.games_locations_id', 'Onde Encontrar', 'multiple', $weaponsFind->getByWeapon($info->id), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setMicropanel('games_locations');
        $formulario->createRow();  
        $formulario->setFields($table.'.purchase_note', 'Observações de Compra', 'editor', $info->purchase_note, 6, false);
        $formulario->setHeight(200);
        $formulario->setFields($table.'.acquire', 'Como adquirir', 'editor', $info->acquire, 6, false);
        $formulario->setHeight(200);
        $formulario->createRow();
        $formulario->setFields($table.'.info_extra', 'Extra Info', 'editor', $info->info_extra, 12, false);
        $formulario->setHeight(200);
        $formulario->createRow();
        $formulario->setFields($table.'.attack', 'Ataque', 'text', $info->attack, 3);
        $formulario->setFields($table.'.attack_percent', 'Ataque %', 'text', $info->attack_percent, 3);
        $formulario->setFields($table.'.materia_slots', 'Materia Slots', 'text', $info->materia_slots, 3);
        $formulario->setHint("Exemplo: 2,2,1 <br> Usado em Final Fantasy VII");
        $formulario->setFields($table.'.growth', 'Crescimento AP', 'text', $info->growth, 3);
        $formulario->createRow();  
        $formulario->setFields('games_weapons_magics.games_magics_id', 'Magias', 'multiple', $weaponsMagics->getByWeapon($info->id), 6);
        $formulario->setList($Magics->getForTable($info->games_id));
        $formulario->setFields('games_weapons_skills.games_skills_id', 'Habilidades', 'multiple', $weaponsSkills->getByWeapon($info->id), 6);
        $formulario->setList($Skills->getForTable($info->games_id));
        $formulario->createRow();  
        $formulario->setFields($table.'.add_status', 'Status Adicionado', 'text', $info->add_status, 6);
        $formulario->setFields($table.'.status_bonus', 'Status Bonus', 'text', $info->status_bonus, 6);
        $formulario->createRow();  
        $formulario->setFields($table.'.img', 'Imagem', 'files', [$info->img], 4);
        if($id > 0){
            $formulario->setPath('/guias/armas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/armas/{id}/');  
        }        
        $formulario->setMax(1);
        $formulario->setFields($table.'.icon', 'Ícone', 'files', [$info->icon], 4);
        if($id > 0){
            $formulario->setPath('/guias/armas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/armas/{id}/');  
        }        
        $formulario->setMax(1);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table.'.icon'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.price', 'Preço', 'text', $info->price, 4);  
        $formulario->createRow(); 
        $formulario->setFields($table.'.order', 'Ordem', 'text', $info->order, 1);  
        $formulario->createRow();  

        $formulario->createPanel('Arma');
        
        $formulario->setFields('games_weapons_status.x_zone', 'X-Zone', 'number', (isset($infoStatus->x_zone)) ? $infoStatus->x_zone : '', 2);
        $formulario->setFields('games_weapons_status.ko', 'K.O.', 'number', (isset($infoStatus->ko)) ? $infoStatus->ko : '', 2);
        $formulario->setFields('games_weapons_status.petrify', 'Petrify.', 'number', (isset($infoStatus->petrify)) ? $infoStatus->petrify : '', 2);
        $formulario->setFields('games_weapons_status.stone', 'Stone', 'number', (isset($infoStatus->stone)) ? $infoStatus->stone : '', 2);
        $formulario->setFields('games_weapons_status.stop', 'Stop', 'number', (isset($infoStatus->stop)) ? $infoStatus->stop : '', 2);
        $formulario->setFields('games_weapons_status.doom', 'Doom', 'number', (isset($infoStatus->doom)) ? $infoStatus->doom : '', 2);
        $formulario->createRow(); 
        $formulario->setFields('games_weapons_status.confuse', 'Confuse', 'number', (isset($infoStatus->confuse)) ? $infoStatus->confuse : '', 2);
        $formulario->setFields('games_weapons_status.sleep', 'Sleep', 'number', (isset($infoStatus->sleep)) ? $infoStatus->sleep : '', 2);
        $formulario->setFields('games_weapons_status.reverse', 'Reverse', 'number', (isset($infoStatus->reverse)) ? $infoStatus->reverse : '', 2);
        $formulario->setFields('games_weapons_status.slow', 'Slow', 'number', (isset($infoStatus->slow)) ? $infoStatus->slow : '',2);
        $formulario->setFields('games_weapons_status.disable', 'Disable', 'number', (isset($infoStatus->disable)) ? $infoStatus->disable : '', 2);
        $formulario->setFields('games_weapons_status.immobilize', 'Immobilize', 'number', (isset($infoStatus->immobilize)) ? $infoStatus->immobilize : '', 2);
        $formulario->createRow(); 
        $formulario->setFields('games_weapons_status.silence', 'Silence', 'number', (isset($infoStatus->silence)) ? $infoStatus->silence : '', 2);
        $formulario->setFields('games_weapons_status.blind', 'Blind', 'number', (isset($infoStatus->blind)) ? $infoStatus->blind : '', 2);
        $formulario->setFields('games_weapons_status.poison', 'Poison', 'number', (isset($infoStatus->poison)) ? $infoStatus->poison : '', 2);
        $formulario->setFields('games_weapons_status.oil', 'Oil', 'number', (isset($infoStatus->oil)) ? $infoStatus->oil : '', 2);
        $formulario->setFields('games_weapons_status.sap', 'SAP', 'number', (isset($infoStatus->sap)) ? $infoStatus->sap : '', 2);
        $formulario->setFields('games_weapons_status.hp_critical', 'HP Critical', 'number', (isset($infoStatus->hp_critical)) ? $infoStatus->hp_critical : '', 2);
        $formulario->createRow(); 
        $formulario->setFields('games_weapons_status.lure', 'Lure', 'number', (isset($infoStatus->lure)) ? $infoStatus->lure : '', 2);
        $formulario->setFields('games_weapons_status.reflect', 'Reflect', 'number', (isset($infoStatus->reflect)) ? $infoStatus->reflect : '', 2); 
        $formulario->setFields('games_weapons_status.protect', 'Protect', 'number', (isset($infoStatus->protect)) ? $infoStatus->protect : '', 2);
        $formulario->setFields('games_weapons_status.shell', 'Shell', 'number', (isset($infoStatus->shell)) ? $infoStatus->shell : '', 2);
        $formulario->setFields('games_weapons_status.haste', 'Haste', 'number', (isset($infoStatus->haste)) ? $infoStatus->haste : '', 2);
        $formulario->setFields('games_weapons_status.bravery', 'Bravery', 'number', (isset($infoStatus->bravery)) ? $infoStatus->bravery : '', 2);
        $formulario->createRow(); 
        $formulario->setFields('games_weapons_status.faith', 'Faith', 'number', (isset($infoStatus->faith)) ? $infoStatus->faith : '', 2);
        $formulario->setFields('games_weapons_status.invisible', 'Invisible', 'number', (isset($infoStatus->invisible)) ? $infoStatus->invisible : '', 2);
        $formulario->setFields('games_weapons_status.regen', 'Regen', 'number', (isset($infoStatus->regen)) ? $infoStatus->regen : '', 2);
        $formulario->setFields('games_weapons_status.float', 'Float', 'number', (isset($infoStatus->float)) ? $infoStatus->float : '', 2);
        $formulario->setFields('games_weapons_status.berserk', 'Berserk', 'number', (isset($infoStatus->berserk)) ? $infoStatus->berserk : '', 2);
        $formulario->setFields('games_weapons_status.libra', 'Libra', 'number', (isset($infoStatus->libra)) ? $infoStatus->libra : '', 2);
        $formulario->createRow(); 
        $formulario->setFields('games_weapons_status.disease', 'Disease', 'number', (isset($infoStatus->disease)) ? $infoStatus->disease : '', 2);
        $formulario->setFields('games_weapons_status.vanish', 'Vanish', 'number', (isset($infoStatus->vanish)) ? $infoStatus->vanish : '', 2);
        $formulario->setFields('games_weapons_status.bubble', 'Bubble', 'number', (isset($infoStatus->bubble)) ? $infoStatus->bubble : '', 2);
        $formulario->createRow(); 
        $formulario->createPanel('Status');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    
    public function getForAutocomplete($game = 0)
    {
        $model = new GamesWeapons();
        $games = $model->getForAutocomplete(request('query'), $game);
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
