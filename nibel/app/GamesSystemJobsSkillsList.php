<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSystemJobsSkillsList extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_system_jobs_skills_list';
    protected $fillable = ['id', 'games_system_jobs_id', 'games_skills_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByJob($job){
        return $this->where('games_system_jobs_id', $job)
                    ->join('games_skills', 'games_skills_id', '=', 'games_skills.id')
                    ->join('games', 'games_skills.games_id', '=', 'games.id')
                    ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                    ->get();
    }

    public function getBySkill($skill){
        return $this->where('games_skills_id', $skill)
                    ->join('games_system_jobs', 'games_system_jobs_id', '=', 'games_system_jobs.id')
                    ->join('games', 'games_system_jobs.games_id', '=', 'games.id')
                    ->select(DB::raw("games_system_jobs.id as code, CONCAT(games_system_jobs.title, ' (', games.title, ')') as label"))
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
