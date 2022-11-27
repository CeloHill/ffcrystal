<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSkills extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_skills';
    protected $fillable = ['id', 'atb_cost', 'stagger_rate', 'stagger_rate_pressure', 'interrupt_strength', 'interrupt_defense', 'atb_regain', 'games_id', 'rank', 'order', 'sphere_grid', 'power', 'element', 'games_skills_types_id', 'trigger', 'range', 'speed','effect',  'title', 'subtitle', 'description', 'acquire', 'image', 'video', 'video_remaster', 'mp', 'ap', 'created_at', 'updated_at', 'deleted_at'];
    
    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                    ->where('games_skills.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_skills.title', 'asc')->limit(30)->get();
    }

    public function getForTable($game = 0)
    {
        if($game > 0){
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->where('games_id', '=', $game)
                        ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                        ->orderby('games_skills.title', 'asc')->get();

        }else{
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                        ->orderby('games_skills.title', 'asc')->get();
        }
    }
    
    public function getByGame($id = 0)
    {
        if($id > 0){
            return $this::join('games_categories_list', 'games_categories_list.games_categories_id', '=', 'games_categories.id')
                        ->where('games_categories_list.games_id', $id)
                        ->get(array('games_categories.id as code', 'games_categories.title as label'));
        }
    }

    public function deleteCategoriesByGame($id)
    {
        if($id > 0){
            
        }
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_chars = new GamesSkillsCharacters();
                $delete_chars->deleteByFK('games_skills_id', $registro);
                $delete_itens = new GamesSkillsItens();
                $delete_itens->deleteByFK('games_skills_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_chars = new GamesSkillsCharacters();
            $delete_chars->deleteByFK('games_skills_id', $id);
            $delete_itens = new GamesSkillsItens();
            $delete_itens->deleteByFK('games_skills_id', $id);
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

    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                    ->where('games_skills.id', $id)
                    ->get();
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }
}
