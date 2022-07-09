<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesRegionsList extends Model
{
    protected $table = 'games_regions_list';
    protected $fillable = ['games_id', 'games_regions_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }



}
