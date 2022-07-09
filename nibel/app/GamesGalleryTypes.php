<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesGalleryTypes extends Model
{
    protected $table = 'games_gallery_types';
    protected $fillable = ['id', 'users_id', 'name', 'url'];
    
    public function getSite($id){

        return $this::where('id', $id)->select($this->fillable)->first();

    }

    public function getSiteForTable(){

        return $this::orderby('id')->get(array('id as code', 'name as label'));

    }

    public function getSiteById($id){

        return $this::where('id', $id)->select(array('id as code', 'name as label'))->first();

    }

    public function getFillable()
    {
        return $this->fillable;   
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

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

}
