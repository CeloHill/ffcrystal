<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FilesGamesCharacters extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_games_characters';
    protected $fillable = ['id', 'files_id', 'games_characters_id'];
    public $timestamps = false;

    public function getByFile($file){
        return $this->where('files_id', $file)
                    ->join('games_characters', 'games_characters_id', '=', 'games_characters.id')
                    ->join('games', 'games_characters.games_id', '=', 'games.id')
                    ->select(DB::raw("games_characters.id as code, CONCAT(games_characters.name, ' (', games.title, ')') as label"))
                    ->get();
    }

    public function deleteByFile($file){
        $this->where('files_id', $file)->delete();
    }

}
