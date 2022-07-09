<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NewsGamesLocations extends Model
{
    protected $table = 'news_games_locations';
    protected $fillable = ['news_id', 'games_locations_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
