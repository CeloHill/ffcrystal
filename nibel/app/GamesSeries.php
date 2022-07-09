<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesSeries extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_series';
    protected $fillable = ['title'];

    public function getSeriesForTable(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getSerieByGame($id = 0){

        if($id > 0){
            return $this::join('games', 'games.games_series_id', '=', 'games_series.id')
                        ->where('games.id', $id)
                        ->get(array('games_series.id as code', 'games_series.title as label'));
        }

    }

    public function getData($id){
        return $this->select('title', 'description', 'logo', 'cover')
                    ->where('id', $id)
                    ->first();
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
