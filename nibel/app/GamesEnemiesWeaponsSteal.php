<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesEnemiesWeaponsSteal extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies_weapons_morph';
    protected $fillable = ['id', 'games_enemies_id', 'games_weapons_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByEnemy($enemy){
        return $this->where('games_enemies_id', $enemy)
                    ->join('games_weapons', 'games_weapons_id', '=', 'games_weapons.id')
                    ->join('games', 'games_weapons.games_id', '=', 'games.id')
                    ->select(DB::raw("games_weapons.id as code, CONCAT(games_weapons.title, ' (', games.title, ')') as label"))
                    ->get();
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            return $this->where('id', $id)->delete();
        }
    }

            
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }
}
