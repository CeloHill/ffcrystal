<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesReleaseDatesConsoles extends Model
{
    protected $table = 'games_release_dates_consoles';
    protected $fillable = ['games_id', 'games_regions_id', 'games_consoles_id', 'games_release_dates_id'];
    // public function getConsolesForTable(){

    //     return $this::orderBy('order', 'asc')->get(array('id as code', 'title as label'));

    // }

    public function getReleaseDatesConsoleByGame($id = 0, $release_date = null){

        if($id > 0){
            if($release_date == null){
                return $this::join('games_consoles', 'games_release_dates_consoles.games_consoles_id', '=', 'games_consoles.id')
                            ->where('games_release_dates_consoles.games_id', $id)
                            ->get(array('games_consoles.id as code', 'games_consoles.title as label', 'games_release_dates_consoles.games_regions_id'));
            }else{
                return $this::join('games_consoles', 'games_release_dates_consoles.games_consoles_id', '=', 'games_consoles.id')
                            ->where('games_release_dates_consoles.games_id', $id)
                            ->where('games_release_dates_consoles.games_release_dates_id', $release_date)
                            ->get(array('games_consoles.id as code', 'games_consoles.title as label', 'games_release_dates_consoles.games_regions_id'));
            }
        }

    }
    
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }
}
