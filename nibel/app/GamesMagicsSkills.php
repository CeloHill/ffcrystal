<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesMagicsSkills extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_magics_skills';
    protected $fillable = ['id', 'games_magics_id', 'games_id', 'name', 'ap', 'ap_icon', 'mp', 'effect', 'quantity', 'order'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByMagic($magic){
        return $this->where('games_magics_id', $magic)
                    ->join('games_skills', 'games_skills_id', '=', 'games_skills.id')
                    ->join('games', 'games_skills.games_id', '=', 'games.id')
                    ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.name, ' (', games.title, ')') as label"))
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
