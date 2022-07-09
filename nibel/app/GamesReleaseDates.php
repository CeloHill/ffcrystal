<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesReleaseDates extends Model
{
    protected $table = 'games_release_dates';
    protected $fillable = ['id', 'games_id', 'games_regions_id', 'release_date'];
    // public function getConsolesForTable(){

    //     return $this::orderBy('order', 'asc')->get(array('id as code', 'title as label'));

    // }

    public function getReleaseDatesByGame($id = 0){

        if($id > 0){
            return $this::join('games_regions', 'games_release_dates.games_regions_id', '=', 'games_regions.id')
                        ->where('games_release_dates.games_id', $id)
                        ->get(array('games_release_dates.id', 'games_release_dates.release_date', 'games_release_dates.games_regions_id', 'games_regions.title', 'games_regions.abreviation'));
        }

    }

    public function getLastId($level){
        $retorno = $this::select('id')
                        ->orderBy('id', 'desc')
                        ->first();
              
        return $retorno['id'];
    }
    
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }
}
