<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TrophiesTypes extends Model
{
    protected $table = 'trophies_types';

    public function getForAutocomplete($query)
    {
        return $this::select('id as code', 'name as label')
                 ->where('name', 'LIKE',  '%' . $query . '%')
                 ->limit(30)
                 ->get();
    } 

    public function getTypes(){

            return $this::orderby('name', 'asc')->get(array('id as code', 'name as label'));

    }    
    
    public function getDataById($id){
        return $this::where('id', $id)
                    ->orderBy('name', 'asc')
                    ->get(['id as code', 'name as label']);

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

    public function getTypesForTableList($id)
    {
        $chapters   = $this->where('id', $id)->get(['id', 'name']);
        $retorno = [];

        foreach ($chapters as $chapter) {
            $retorno[] = array('id' => $chapter->id, 'title' => $chapter->name, 'url' => array('game' => $chapter->id));
        }

        return $retorno;
    }

}
