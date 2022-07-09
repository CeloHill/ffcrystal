<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesStatus extends Model
{
    protected $table = 'games_status';

    public function getStatus(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getStatusByGame($id = 0){

        if($id > 0){
            return $this::join('games', 'games.games_status_id', '=', 'games_status.id')
                        ->where('games.id', $id)
                        ->get(array('games_status.id as code', 'games_status.title as label'));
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
