<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemModules extends Model
{
   
    protected $table = 'system_modules';

    public function getSystemModulesForTable(){

        return $this::orderby('id', 'desc')->get(array('id as code', 'title as label'));

    }

    public function getModules($id){

        return $this::where('id', $id)->first();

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
