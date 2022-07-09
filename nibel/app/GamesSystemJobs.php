<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSystemJobs extends Model
{
    protected $table = 'games_system_jobs';
    protected $fillable = ['id', 'games_id', 'title', 'body', 'img_mini', 'img_list', 'img_profile', 'requirement', 'status', 'description', 'description_eng', 'order'];
    
    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_system_jobs.id as code, CONCAT(games_system_jobs.title, ' (', games.title, ')') as label"))
                    ->where('games_system_jobs.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_system_jobs.title', 'asc')->limit(30)->get();
    } 

    public function getJobs(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getJobById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'title as label'));
        }

    }

    public function getJobsForTable(){
        return $this::orderBy('title', 'asc')
                    ->get(array('id as code', 'title as label'));
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }
    
    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
        }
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
