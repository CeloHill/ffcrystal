<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesEnemiesLevelMagicsDraw extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies_level_magics_draw';
    protected $fillable = ['games_enemies_level_magics_draw.id', 'games_enemies_level_id', 'games_magics_id'];
    public $timestamps = false;
    
    public function getByLevelId($level){
        return $this->where('games_enemies_level_id', $level)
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
