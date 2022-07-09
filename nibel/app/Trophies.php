<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trophies extends Model
{
    protected $table = 'trophies';
    protected $fillable = ['id', 'trophies_types_id', 'games_id', 'guide_ptbr', 'guide_en', 'name_ptbr', 'requirement_ptbr', 'name_en', 'requirement_en', 'rarity', 'image', 'views', 'order', 'created_at', 'updated_at', 'deleted_at'];

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }

    public function mention($query)
    {
        return $this->select('trophies.id', 'games_id', 'name_ptbr', 'name_en', 'games.url', 'games.title as game', 'image')
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->where('games.active', 1)
                    ->where('name_ptbr', 'LIKE',  '%' . $query . '%')
                    ->orWhere('name_en', 'LIKE',  '%' . $query . '%')
                    ->limit(20)
                    ->get();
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
