<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesMagics extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_magics';
    protected $fillable = ['games_magics.id', 'games_magics_categories_id', 'games_id', 'title', 'description', 'image', 'price', 'acquire', 'purchase_note', 'elemental_attack', 'elemental_defense', 'status_attack', 'status_defense', 'hp', 'str', 'vit', 'mag', 'spr', 'spd', 'eva', 'hit', 'luck', 'mp', 'price_sell', 'ap_max', 'ap_cost', 'mp_cost', 'status_effect', 'note', 'order'];

    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                    ->where('games_magics.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_magics.title', 'asc')->limit(30)->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getForTable($game = 0)
    {
        if($game > 0){
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->where('games_id', '=', $game)
                        ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                        ->orderby('games_magics.title', 'asc')->get();
        }else{
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                        ->orderby('games_magics.title', 'asc')->get();
        }
    }
    

    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                    ->where('games_magics.id', $id)
                    ->get();
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_buy = new GamesMagicsBuy();
                $delete_buy->deleteByFK('games_magics_id', $registro);
                $delete_find = new GamesMagicsFind();
                $delete_find->deleteByFK('games_magics_id', $registro);
                $delete_skills = new GamesMagicsSkills();
                $delete_skills->deleteByFK('games_magics_id', $registro);
                $delete_chars = new GamesMagicsCharacters();
                $delete_chars->deleteByFK('games_magics_id', $registro);

                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_buy = new GamesMagicsBuy();
            $delete_buy->deleteByFK('games_magics_id', $id);
            $delete_find = new GamesMagicsFind();
            $delete_find->deleteByFK('games_magics_id', $id);
            $delete_skills = new GamesMagicsSkills();
            $delete_skills->deleteByFK('games_magics_id', $id);
            $delete_chars = new GamesMagicsCharacters();
            $delete_chars->deleteByFK('games_magics_id', $id);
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
