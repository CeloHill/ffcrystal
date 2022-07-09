<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FilesGamesLocations extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_games_locations';
    protected $fillable = ['id', 'files_id', 'games_locations_id'];
    public $timestamps = false;

    public function getByFile($file){
        return $this->where('files_id', $file)
                    ->join('games_locations', 'games_locations_id', '=', 'games_locations.id')
                    ->join('games', 'games_locations.games_id', '=', 'games.id')
                    ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                    ->get();
    }

    public function deleteByFile($file){
        $this->where('files_id', $file)->delete();
    }

}
