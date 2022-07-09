<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesTypes extends Model
{
    protected $table = 'games_types';

    public function getTypes(){

            return $this::orderby('name', 'asc')->get(array('id as code', 'name as label'));

    }    

    public function getTypesById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'name as label'));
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
