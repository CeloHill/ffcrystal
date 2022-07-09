<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesCompaniesProducers extends Model
{
    protected $table = 'games_companies_producers';
    protected $fillable = ['games_id', 'games_companies_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
