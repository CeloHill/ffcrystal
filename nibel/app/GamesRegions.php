<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesRegions extends Model
{
    protected $table = 'games_regions';
    
    public function getRegions(){

        return $this::orderBy('title', 'asc')->get(array('id as code', 'title as label', 'abreviation as pre'));

    }

    public function getRegionsByGame($id){

        if($id > 0){
            return $this::join('games_regions_list', 'games_regions_list.games_regions_id', '=', 'games_regions.id')
                        ->where('games_regions_list.games_id', $id)
                        ->get(array('games_regions.id as code', 'games_regions.title as label'));
        }

    }

    public function getReturnId($id){
        return $id;
    }

    public function getRegionsById($id){

        if($id > 0){
            return $this->where('id', $id)
                        ->get(array('games_regions.id as code', 'games_regions.title as label'));
        }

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
