<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesBoxes extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */

    protected $table = 'games_boxes';
    protected $fillable = ['id', 'games_id', 'files_id', 'games_consoles_id', 'games_regions_id', 'main'];

    public function getBoxesGames($game, $plataforma = false)
    {

        if($plataforma !== false){

            return DB::table('games_boxes')->select('id', 'games_id', 'files_id', 'games_consoles_id', 'main')->where('games_id',  $game)->where('games_consoles_id', $plataforma)->limit(900)->get();

        }else{
        
            return DB::table('games_boxes')->select('id', 'games_id', 'files_id', 'games_consoles_id', 'main')->where('games_id',  $game)->limit(900)->get();

        }

    } 

        
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
