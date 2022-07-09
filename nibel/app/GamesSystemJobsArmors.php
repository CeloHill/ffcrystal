<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSystemJobsArmors extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_system_jobs_armors';
    protected $fillable = ['id', 'games_system_jobs_id', 'games_armors_categories_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByJob($job){
        return $this->where('games_system_jobs_id', $job)
                    ->select('id', 'games_system_jobs_id', 'games_armors_categories_id')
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
