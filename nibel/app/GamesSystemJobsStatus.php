<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesSystemJobsStatus extends Model
{
    protected $table = 'games_system_jobs_status';
    protected $fillable = ['id', 'games_system_jobs_id', 'move_rate', 'jump_rate', 'speed', 'jp_master', 'jp_master_remake', 'magical_evasion_rate', 'physical_evasion_rate', 'base_attack', 'base_magic', 'base_HP', 'base_MP', 'created_at', 'updated_at', 'deleted_at'];

    public function getStatus($id){

        return $this::where('games_system_jobs_id', $id)->select('move_rate', 'jump_rate', 'speed', 'physical_evasion_rate', 'base_attack', 'base_magic', 'base_HP', 'jp_master', 'jp_master_remake', 'magical_evasion_rate', 'base_MP')->first();

    }
        
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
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
