<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesCharactersJobs extends Model
{
    protected $table = 'games_characters_jobs';
    protected $fillable = ['id', 'title', 'title_eng', 'created_at', 'updated_at', 'deleted_at'];
    
    public function getCharactersJobs(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getCharactersJobsById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'title as label'));
        }

    }

    public function getCharactersJobsForTable(){
        return $this::orderBy('title', 'asc')
                    ->get(array('id as code', 'title as label'));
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
