<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesAccessoriesMagics extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_accessories_magics';
    protected $fillable = ['id', 'games_accessories_id', 'games_magics_id'];
    public $timestamps = false;
    
    public function getByAccessory($accessory)
    {
        return $this->where('games_accessories_id', $accessory)
                    ->join('games_magics', 'games_magics_id', '=', 'games_magics.id')
                    ->join('games', 'games_magics.games_id', '=', 'games.id')
                    ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                    ->get();
    }
    
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
