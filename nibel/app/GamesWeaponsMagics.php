<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesWeaponsMagics extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_weapons_magics';
    protected $fillable = ['id', 'games_weapons_id', 'games_magics_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByWeapon($weapon){
        return $this->where('games_weapons_id', $weapon)
                    ->join('games_magics', 'games_magics_id', '=', 'games_magics.id')
                    ->join('games', 'games_magics.games_id', '=', 'games.id')
                    ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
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
