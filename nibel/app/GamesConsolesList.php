<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesConsolesList extends Model
{
    protected $table = 'games_consoles_list';
    protected $fillable = ['games_id', 'games_consoles_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
