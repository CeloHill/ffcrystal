<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesParents extends Model
{
    protected $table = 'games_parents';
    protected $fillable = ['id', 'games_id', 'games_parent_id'];

    public function getTypes(){

            return $this::orderby('name', 'asc')->get(array('id as code', 'name as label'));

    }    

    public function getParentsByGame($id = 0)
    {
        if($id > 0){
            return $this::join('games', 'games.id', '=', 'games_parents.games_parent_id')
                        ->where('games_parents.games_id', $id)
                        ->get(array('games.id as code', 'games.title as label'));
        }
    }

    public function getTypesById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'name as label'));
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

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
