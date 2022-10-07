<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSummons extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_summons';
    protected $fillable = ['games_summons.id', 'power', 'games_id',  'boost', 'show_ap_skills_list', 'level_label', 'animation_time', 'games_elements_id', 'ap', 'ap_note', 'mp_original', 'mp_relearned', 'name', 'description', 'img_mini', 'img_list', 'img_profile', 'acquire', 'order', 'active'];

    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_summons.id as code, CONCAT(games_summons.name, ' (', games.title, ')') as label"))
                    ->where('games_summons.name', 'LIKE', '%' . $query . '%')
                    ->orderby('games_summons.name', 'asc')->limit(30)->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getForSelect($summon){
        return $this->where($this->table.'.id', $summon)
                    ->join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw($this->table.".id as code, CONCAT(name, ' (', games.title, ')') as label"))
                    ->get();
    }


    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_summons.id as code, CONCAT(games_summons.title, ' (', games.title, ')') as label"))
                    ->where('games_summons.id', $id)
                    ->get();
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_lv = new GamesSummonsLevel();
                $delete_lv->deleteByFK('games_summons_id', $registro);
                $delete_skills = new GamesSummonsSkills();
                $delete_skills->deleteByFK('games_summons_id', $registro);
                $delete_skills_start = new GamesSummonsSkillsStarters();
                $delete_skills_start->deleteByFK('games_summons_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_lv = new GamesSummonsLevel();
            $delete_lv->deleteByFK('games_summons_id', $id);
            $delete_skills = new GamesSummonsSkills();
            $delete_skills->deleteByFK('games_summons_id', $id);
            $delete_skills_start = new GamesSummonsSkillsStarters();
            $delete_skills_start->deleteByFK('games_summons_id', $id);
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
