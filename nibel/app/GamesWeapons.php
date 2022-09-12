<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesWeapons extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_weapons';
    protected $fillable = ['games_weapons.id','games_licenses_id', 'speed', 'vit', 'magic', 'charge_time', 'combo_rate', 'metal', 'users_id', 'range', 'evade_percent', 'games_id', 'games_weapons_categories_id',  'profile_eng', 'profile', 'games_elements_id','title', 'img', 'icon', 'price', 'attack', 'attack_percent', 'materia_slots', 'acquire', 'growth', 'info_extra', 'description', 'description_eng', 'purchase_note', 'add_status', 'status_bonus', 'order', 'created_at', 'updated_at', 'deleted_at'];
    
    public function getForAutocomplete($query, $game = 0)
    {
        $resultados =  $this::join('games', 'games_id', '=', 'games.id')
                            ->select(DB::raw("games_weapons.id as code, CONCAT(games_weapons.title, ' (', games.title, ')') as label"))
                            ->where('games_weapons.title', 'LIKE',  '%' . $query . '%')
                            ->orderby('games_weapons.title', 'asc');
        if($game > 0){
            $resultados =  $resultados->where('games_weapons.games_id', '=',  $game)->limit(30)->get();
        }else{
            $resultados =  $resultados->limit(30)->get();
        }

        return $resultados;
    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', DB::raw($this->table . ".title as name, CONCAT(" . $this->table . ".title, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Arma" as type'), $this->table . '.img as poster')
                 ->where($this->table . '.title', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getWeaponsCategoriesById($id = 0)
    {
        return $this::where('id', $id)->get(array('id as code', 'title as label'));
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_buy = new GamesWeaponsBuy();
                $delete_buy->deleteByFK('games_weapons_id', $registro);
                $delete_find = new GamesWeaponsFind();
                $delete_find->deleteByFK('games_weapons_id', $registro);
                $delete_itens = new GamesWeaponsItens();
                $delete_itens->deleteByFK('games_weapons_id', $registro);
                $delete_categ = new GamesWeaponsCategories();
                $delete_categ->deleteByFK('games_weapons_id', $registro);
                $delete_local = new GamesWeaponsLocations();
                $delete_local->deleteByFK('games_weapons_id', $registro);
                $delete_skills = new GamesWeaponsSkills();
                $delete_skills->deleteByFK('games_weapons_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_buy = new GamesWeaponsBuy();
            $delete_buy->deleteByFK('games_weapons_id', $id);
            $delete_find = new GamesWeaponsFind();
            $delete_find->deleteByFK('games_weapons_id', $id);
            $delete_itens = new GamesWeaponsItens();
            $delete_itens->deleteByFK('games_weapons_id', $id);
            $delete_categ = new GamesWeaponsCategories();
            $delete_categ->deleteByFK('games_weapons_id', $id);
            $delete_local = new GamesWeaponsLocations();
            $delete_local->deleteByFK('games_weapons_id', $id);
            $delete_skills = new GamesWeaponsSkills();
            $delete_skills->deleteByFK('games_weapons_id', $id);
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


    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }


}
