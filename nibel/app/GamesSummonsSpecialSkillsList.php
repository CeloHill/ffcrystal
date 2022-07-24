<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSummonsSpecialSkillsList extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_summons_special_skills_list';
    protected $fillable = ['id', 'games_summons_id', 'games_summons_special_skills_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getBySummon($summon){
        return $this->where('games_summons_id', $summon)
                    ->join('games_summons_special_skills', 'games_summons_special_skills_id', '=', 'games_summons_special_skills.id')
                    ->join('games', 'games_summons_special_skills.games_id', '=', 'games.id')
                    ->select(DB::raw("games_summons_special_skills.id as code, CONCAT(games_summons_special_skills.title, ' (', games.title, ')') as label"))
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
