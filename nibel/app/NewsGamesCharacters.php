<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NewsGamesCharacters extends Model
{
    protected $table = 'news_games_characters';
    protected $fillable = ['news_id', 'games_characters_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
