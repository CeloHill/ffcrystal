<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesMainBoxes extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */

    protected $table = 'games_main_boxes';
    protected $fillable = ['id', 'games_id', 'files_id', 'games_regions_id', 'games_consoles_id'];

    public function getBoxesGames($game, $plataforma = null, $region = null)
    {

        if($plataforma !== null){

            return DB::table('games_main_boxes')->select('id', 'games_id', 'files_id', 'games_consoles_id')->where('games_id',  $game)->where('games_consoles_id', $plataforma)->limit(900)->get();

        }else{
            if($region !== null){
                return DB::table('games_main_boxes')->select('id', 'games_id', 'files_id', 'games_consoles_id')->where('games_id',  $game)->where('games_regions_id',  $region)->limit(900)->get();
            }else{
                return DB::table('games_main_boxes')->select('id', 'games_id', 'files_id', 'games_consoles_id')->where('games_id',  $game)->limit(900)->get();
            }

        }

    } 

        
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
