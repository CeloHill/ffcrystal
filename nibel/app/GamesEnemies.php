<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\GamesEnemiesAccessoriesDrop;
use App\GamesEnemiesAccessoriesMorph;
use App\GamesEnemiesAccessoriesSteal;
use App\GamesEnemiesArmorsDrop;
use App\GamesEnemiesArmorsMorph;
use App\GamesEnemiesArmorsSteal;
use App\GamesEnemiesItensDrop;
use App\GamesEnemiesItensMorph;
use App\GamesEnemiesItensSteal;
use App\GamesEnemiesLevelItensDrop;
use App\GamesEnemiesLevelItensSteal;
use App\GamesEnemiesLevelMagicsDraw;
use App\GamesEnemiesLevelSummonsDraw;
use App\GamesEnemiesLocations;
use App\GamesEnemiesWeaponsDrop;
use App\GamesEnemiesWeaponsMorph;
use App\GamesEnemiesWeaponsSteal;


class GamesEnemies extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies';
    protected $fillable = ['id', 'games_id', 'games_skills_id', 'overkillAp', 'monsterArena', 'overkillHp', 'scan_en', 'scan_pt', 'sensor_en', 'sensor_pt', 'bribe', 'games_magics_id', 'move', 'jump', 'evasion', 'mag_evasion', 'games_enemies_types_id', 'name', 'image', 'icon', 'drop_card', 'spirit', 'speed', 'strength', 'level', 'level_formula', 'hp', 'mp', 'attack', 'magic_attack', 'defense', 'magic_defense', 'dexterity', 'percentual_defense', 'luck', 'attacks', 'absorbs', 'block', 'resist', 'vulnerable', 'imune', 'exp', 'ap', 'gil', 'observacao'];
    
    public function getForAutocomplete($query){

        return DB::table('games_enemies')
                 ->join('games', 'games_enemies.games_id', '=', 'games.id')
                 ->select(DB::raw("games_enemies.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                 ->where('games_enemies.name', 'LIKE',  '%' . $query . '%')
                 ->limit(30)
                 ->get();

    }

    
    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', 'games_id', DB::raw($this->table . ".name, CONCAT(" . $this->table . ".name, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Inimigo" as type'), $this->table . '.image as poster')
                 ->where($this->table . '.name', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getGameTableFilter($id)
    {
        $game = $this->where('games.id', $id)
                     ->rightJoin('games', 'games_id', '=', 'games.id')
                     ->get(['games.id', 'games.title']);

        $retorno[] = array('id' => $game->get('id'), 'title' => $game->get('title'), 'url' => array('game' => $game->get('id')));

        return $retorno;
    }

    public function getCharactersById($id = 0, $withGames = false){
        if($id > 0){
            if($withGames){
                return $this::where('games_enemies.id', $id)
                            ->join('games', 'games_id', '=', 'games.id')
                            ->select(DB::raw("games_enemies.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                            ->get();
            }else{
                return $this::where('id', $id)->get(array('id as code', 'name as label'));
            }
        }
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $enemiesAcDrop = new GamesEnemiesAccessoriesDrop();
                $enemiesAcDrop->deleteByFK('games_enemies_id', $registro);
                $enemiesAcMorph = new GamesEnemiesAccessoriesMorph();
                $enemiesAcMorph->deleteByFK('games_enemies_id', $registro);
                $enemiesAcSteal = new GamesEnemiesAccessoriesSteal();
                $enemiesAcSteal->deleteByFK('games_enemies_id', $registro);
                $enemiesArDrop = new GamesEnemiesArmorsDrop();
                $enemiesArDrop->deleteByFK('games_enemies_id', $registro);
                $enemiesArMorph = new GamesEnemiesArmorsMorph();
                $enemiesArMorph->deleteByFK('games_enemies_id', $registro);
                $enemiesArSteal = new GamesEnemiesArmorsSteal();
                $enemiesArSteal->deleteByFK('games_enemies_id', $registro);
                $enemiesItDrop = new GamesEnemiesItensDrop();
                $enemiesItDrop->deleteByFK('games_enemies_id', $registro);
                $enemiesItMorph = new GamesEnemiesItensMorph();
                $enemiesItMorph->deleteByFK('games_enemies_id', $registro);
                $enemiesItSteal = new GamesEnemiesItensSteal();
                $enemiesItSteal->deleteByFK('games_enemies_id', $registro);
                $enemiesLevelItDrop = new GamesEnemiesLevelItensDrop();
                $enemiesLevelItDrop->deleteByFK('games_enemies_id', $registro);
                $enemiesLevelItSteal = new GamesEnemiesLevelItensSteal();
                $enemiesLevelItSteal->deleteByFK('games_enemies_id', $registro);
                $enemiesLevelMgDraw = new GamesEnemiesLevelMagicsDraw();
                $enemiesLevelMgDraw->deleteByFK('games_enemies_id', $registro);
                $enemiesLevelSuDraw = new GamesEnemiesLevelSummonsDraw();
                $enemiesLevelSuDraw->deleteByFK('games_enemies_id', $registro);
                $enemiesLocations = new GamesEnemiesLocations();
                $enemiesLocations->deleteByFK('games_enemies_id', $registro);
                $enemiesWDrop = new GamesEnemiesWeaponsDrop();
                $enemiesWDrop->deleteByFK('games_enemies_id', $registro);
                $enemiesWMorph = new GamesEnemiesWeaponsMorph();
                $enemiesWMorph->deleteByFK('games_enemies_id', $registro);
                $enemiesWSteal = new GamesEnemiesWeaponsSteal();
                $enemiesWSteal->deleteByFK('games_enemies_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $enemiesAcDrop = new GamesEnemiesAccessoriesDrop();
            $enemiesAcDrop->deleteByFK('games_enemies_id', $id);
            $enemiesAcMorph = new GamesEnemiesAccessoriesMorph();
            $enemiesAcMorph->deleteByFK('games_enemies_id', $id);
            $enemiesAcSteal = new GamesEnemiesAccessoriesSteal();
            $enemiesAcSteal->deleteByFK('games_enemies_id', $id);
            $enemiesArDrop = new GamesEnemiesArmorsDrop();
            $enemiesArDrop->deleteByFK('games_enemies_id', $id);
            $enemiesArMorph = new GamesEnemiesArmorsMorph();
            $enemiesArMorph->deleteByFK('games_enemies_id', $id);
            $enemiesArSteal = new GamesEnemiesArmorsSteal();
            $enemiesArSteal->deleteByFK('games_enemies_id', $id);
            $enemiesItDrop = new GamesEnemiesItensDrop();
            $enemiesItDrop->deleteByFK('games_enemies_id', $id);
            $enemiesItMorph = new GamesEnemiesItensMorph();
            $enemiesItMorph->deleteByFK('games_enemies_id', $id);
            $enemiesItSteal = new GamesEnemiesItensSteal();
            $enemiesItSteal->deleteByFK('games_enemies_id', $id);
            $enemiesLevelItDrop = new GamesEnemiesLevelItensDrop();
            $enemiesLevelItDrop->deleteByFK('games_enemies_id', $id);
            $enemiesLevelItSteal = new GamesEnemiesLevelItensSteal();
            $enemiesLevelItSteal->deleteByFK('games_enemies_id', $id);
            $enemiesLevelMgDraw = new GamesEnemiesLevelMagicsDraw();
            $enemiesLevelMgDraw->deleteByFK('games_enemies_id', $id);
            $enemiesLevelSuDraw = new GamesEnemiesLevelSummonsDraw();
            $enemiesLevelSuDraw->deleteByFK('games_enemies_id', $id);
            $enemiesLocations = new GamesEnemiesLocations();
            $enemiesLocations->deleteByFK('games_enemies_id', $id);
            $enemiesWDrop = new GamesEnemiesWeaponsDrop();
            $enemiesWDrop->deleteByFK('games_enemies_id', $id);
            $enemiesWMorph = new GamesEnemiesWeaponsMorph();
            $enemiesWMorph->deleteByFK('games_enemies_id', $id);
            $enemiesWSteal = new GamesEnemiesWeaponsSteal();
            $enemiesWSteal->deleteByFK('games_enemies_id', $id);            
            return $this->where('id', $id)->delete();
        }
    }

    public function deleteByFK($fk, $id)
    {
        $getId = $this->where($fk, $id)->select(['id'])->get();
        foreach($getId as $dId){
            $this->deleteById($dId->id);
        }
    }

}
