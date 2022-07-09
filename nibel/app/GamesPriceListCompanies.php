<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesPriceListCompanies extends Model
{
    //

    protected $table = 'games_price_list_companies';
    protected $fillable = ['url', 'name', 'description'];

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }
}
