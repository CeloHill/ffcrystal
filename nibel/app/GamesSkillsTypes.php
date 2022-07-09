<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesSkillsTypes extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_skills_types';
    protected $fillable = ['id', 'name', 'description'];
    
    public function getForTable()
    {
        return $this::orderby('games_skills_types.name', 'asc')
                    ->limit(300)
                    ->get(['id as code', 'name as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getDataById($id){
        return $this->select(['id as code', 'name as label'])
                    ->where('id', $id)
                    ->first();
    }


    public function getSkillsTypesByJob($job)
    {
        return $this::join('games_system_jobs_skills', 'games_system_jobs_skills.games_skills_types_id', '=', 'games_skills_types.id')
                    ->where('games_system_jobs_skills.games_system_jobs_id', $job)
                    ->get(array('games_skills_types.id as code', 'games_skills_types.name as label'));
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

}
