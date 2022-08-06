<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesLinks extends Model
{
    protected $table = 'games_links';
    protected $fillable = ['id', 'games_id', 'website', 'steam', 'epic', 'apple_iphone', 'apple_ipad', 'android', 'psn', 'xbox_live', 'nintendo'];

    public function getLinks($id){

        return $this::where('games_id', $id)->select('website', 'steam', 'epic', 'apple_iphone', 'apple_ipad', 'android', 'psn', 'xbox_live', 'nintendo')->first();

    }
        
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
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
