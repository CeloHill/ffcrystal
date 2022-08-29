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
        $weaponsMagics = new GamesWeaponsMagics();
        $characters    = new GamesCharacters();
        $Elements      = new GamesElements();
        $Skills        = new GamesSkills();
        $Magics        = new GamesMagics();
        $categories    = new GamesWeaponsCategories();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.title', 'Arma', 'text', $info->title, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.games_weapons_categories_id', 'Tipo de Armamento', 'select', $categories->getWeaponsCategoriesById($info->games_weapons_categories_id), 6, true);
        $formulario->setList($categories->getWeaponsCategoriesForTable());
        $formulario->setMicropanel('games_weapons_categories');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_weapons_categories_id'], 'fas fa-thumbtack');
        $formulario->setFields($table.'.games_elements_id', 'Elemento', 'select', $info->games_elements_id, 6);
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => $table . '.games_elements_id'], 'fas fa-thumbtack');
        $formulario->setList($Elements->getForTable());
        $formulario->createRow();
        $formulario->setFields('games_weapons_characters.games_characters_id', 'Personagens', 'multiple', $weaponsChars->getByWeapon($info->id), 6);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setAppend('button', '', ['function' => 'pinField', 'params' => 'games_weapons_characters.games_characters_id'], 'fas fa-thumbtack');
        $formulario->setFields('games_weapons_itens.games_itens_id', 'Itens Necessários', 'multiple', $weaponsItens->getByWeapon($info->id), 6);
        $formulario->setSource('api/gamesItens/autocomplete');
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
