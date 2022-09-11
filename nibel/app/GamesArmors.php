<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\GamesArmorsBuy;
use App\GamesArmorsFind;
use App\GamesArmorsCompatibility;
use App\GamesArmorsStarters;
class GamesArmors extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_armors';
    protected $fillable = ['games_armors.id', 'games_id', 'hp', 'mp', 'games_armors_categories_id', 'name', 'icon', 'image', 'description', 'description_eng', 'defense', 'defense_percent', 'magic_defense', 'magic_defense_percent', 'magic_evade', 'evade', 'magic', 'strength', 'speed', 'spirit', 'elemental_boost', 'elemental_halved', 'elemental_nullify', 'elemental_absorved', 'materia_slots', 'price', 'acquire', 'effect', 'effect_eng', 'growth', 'purchase_note'];
    
    public function getForAutocomplete($query, $game = 0)
    {
        $resultados = $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_armors.id as code, CONCAT(games_armors.name, ' (', games.title, ')') as label"))
                    ->where('games_armors.name', 'LIKE', '%' . $query . '%')
                    ->orderby('games_armors.name', 'asc');

        if($game > 0){
            $resultados =  $resultados->where('games_armors.games_id', '=',  $game)->limit(30)->get();
        }else{
            $resultados =  $resultados->limit(30)->get();
        }

        return $resultados;
    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', DB::raw($this->table . ".name as name, CONCAT(" . $this->table . ".name, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Equipamentos" as type'), $this->table . '.image as poster')
                 ->where($this->table . '.name', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }
    
    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
        }
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_buy = new GamesArmorsBuy();
                $delete_buy->deleteByFK('games_armors_id', $registro);
                $delete_find = new GamesArmorsFind();
                $delete_find->deleteByFK('games_armors_id', $registro);
                $delete_comp = new GamesArmorsCompatibility();
                $delete_comp->deleteByFK('games_armors_id', $registro);
                $delete_starters = new GamesArmorsStarters();
                $delete_starters->deleteByFK('games_armors_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_buy = new GamesArmorsBuy();
            $delete_buy->deleteByFK('games_armors_id', $id);
            $delete_find = new GamesArmorsFind();
            $delete_find->deleteByFK('games_armors_id', $id);
            $delete_comp = new GamesArmorsCompatibility();
            $delete_comp->deleteByFK('games_armors_id', $id);
            $delete_starters = new GamesArmorsStarters();
            $delete_starters->deleteByFK('games_armors_id', $id);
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
