<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesLocationsTypes extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_locations_types';
    protected $fillable = ['id', 'games_id', 'title'];

    public function getLocationsTypesForTable(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getData($id){
        return $this->select('title', 'description', 'logo', 'cover')
                    ->where('id', $id)
                    ->first();
    }

    public function getLocationById($id){

        return $this::where('id', $id)->select(array('id as code', 'title as label'))->first();

    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            return $this->where('id', $id)->delete();
        }
    }

}
