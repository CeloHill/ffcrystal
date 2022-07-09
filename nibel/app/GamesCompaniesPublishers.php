<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesCompaniesPublishers extends Model
{
    protected $table = 'games_companies_publishers';
    protected $fillable = ['games_id', 'games_companies_id', 'games_regions_id', 'games_release_dates_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
