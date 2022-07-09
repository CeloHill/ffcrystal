<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FilesGamesWeapons extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_games_weapons';
    protected $fillable = ['id', 'files_id', 'games_weapons_id'];
    public $timestamps = false;

    public function deleteByFile($file){
        $this->where('files_id', $file)->delete();
    }

}
