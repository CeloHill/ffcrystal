<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSummonsSpecialSkills extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_summons_special_skills';
    protected $fillable = ['id', 'games_id', 'files_id', 'games_summons_id', 'title', 'description', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_summons_special_skills.id as code, CONCAT(games_summons_special_skills.title, ' (', games.title, ')') as label"))
                    ->where('games_summons_special_skills.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_summons_special_skills.title', 'asc')->limit(30)->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_summons_special_skills.id as code, CONCAT(games_summons_special_skills.title, ' (', games.title, ')') as label"))
                    ->where('games_summons_special_skills.id', $id)
                    ->get();
    }

    public function deleteById($id)
    {
        // if(is_array($id)){
        //     foreach($id as $registro){
        //         $delete_lv = new GamesSummonsLevel();
        //         $delete_lv->deleteByFK('games_summons_id', $registro);
        //         $delete_skills = new GamesSummonsSkills();
        //         $delete_skills->deleteByFK('games_summons_id', $registro);
        //         $delete_skills_start = new GamesSummonsSkillsStarters();
        //         $delete_skills_start->deleteByFK('games_summons_id', $registro);
        //         $this->where('id', $registro)->delete();
        //     }
        //     return true;
        // }else{
        //     $delete_lv = new GamesSummonsLevel();
        //     $delete_lv->deleteByFK('games_summons_id', $id);
        //     $delete_skills = new GamesSummonsSkills();
        //     $delete_skills->deleteByFK('games_summons_id', $id);
        //     $delete_skills_start = new GamesSummonsSkillsStarters();
        //     $delete_skills_start->deleteByFK('games_summons_id', $id);
        //     return $this->where('id', $id)->delete();
        // }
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
