<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
class FilesGames extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_games';
    protected $fillable = ['id', 'files_id', 'files_path_id', 'games_id'];
    public $timestamps = false;

    public function getFilesByGame($game)
    {
            return $this::where('id', $game)
                        ->select($this->fillable)
                        ->first();
    }

    public function deleteByFile($file){
        $this->where('files_id', $file)->delete();
    }

}
