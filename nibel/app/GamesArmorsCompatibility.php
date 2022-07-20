<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesArmorsCompatibility extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_armors_compatibility';
    protected $fillable = ['id', 'games_armors_id', 'games_characters_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getDataByArmor($armor){
        return $this->where('games_armors_id', $armor)
                    ->select($this->fillable)
                    ->get();
    }

    public function getByArmor($armor){
        return $this->where('games_armors_id', $armor)
                    ->join('games_characters', 'games_characters_id', '=', 'games_characters.id')
                    ->join('games', 'games_characters.games_id', '=', 'games.id')
                    ->select(DB::raw("games_characters.id as code, CONCAT(games_characters.name, ' (', games.title, ')') as label"))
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
