<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesAccessoriesBuy extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_accessories_buy';
    protected $fillable = ['id', 'games_accessories_id', 'games_locations_id'];
    public $timestamps = false;
    
    public function getByAccessory($accessory)
    {
        return $this->where('games_accessories_id', $accessory)
                    ->join('games_locations', 'games_locations_id', '=', 'games_locations.id')
                    ->join('games', 'games_locations.games_id', '=', 'games.id')
                    ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                    ->get();
    }
    
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
