<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NewsSpoilers extends Model
{
    protected $table = 'news_spoilers';
    protected $fillable = ['news_id', 'games_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
