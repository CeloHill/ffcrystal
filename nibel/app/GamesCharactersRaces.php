<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesCharactersRaces extends Model
{
    protected $table = 'games_characters_races';
    protected $fillable = ['id', 'games_id', 'title', 'body', 'image', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return DB::table('games_characters_races')
                 ->select('id as code', 'title as label')
                 ->where('title', 'LIKE',  '%' . $query . '%')
                 ->limit(30)
                 ->get();
    } 
    
    public function getRaces(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }
    
    public function getRaceById($id = 0){

        if($id > 0){
            return $this::where('id', $id)->get(array('id as code', 'title as label'));
        }

    }

    public function getRacesForTable(){
        return $this::orderBy('title', 'asc')
                    ->get(array('id as code', 'title as label'));
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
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
