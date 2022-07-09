<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesCharactersCategories extends Model
{
    protected $table = 'games_characters_categories';
    
    
    public function getCharactersCategories(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getCharactersCategoriesById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'title as label'));
        }

    }

    public function getCharactersCategoriesForTable(){
        return $this::orderBy('title', 'asc')
                    ->get(array('id as code', 'title as label'));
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
