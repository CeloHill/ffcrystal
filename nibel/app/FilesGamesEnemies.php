<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FilesGamesEnemies extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_games_enemies';
    protected $fillable = ['id', 'files_id', 'games_enemies_id'];
    public $timestamps = false;

    public function getByFile($file){
        return $this->where('files_id', $file)
                    ->join('games_enemies', 'games_enemies_id', '=', 'games_enemies.id')
                    ->join('games', 'games_enemies.games_id', '=', 'games.id')
                    ->select(DB::raw("games_enemies.id as code, CONCAT(games_enemies.name, ' (', games.title, ')') as label"))
                    ->get();
    }

    public function deleteByFile($file){
        $this->where('files_id', $file)->delete();
    }

}
