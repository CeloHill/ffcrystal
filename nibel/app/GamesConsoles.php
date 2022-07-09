<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesConsoles extends Model
{
    protected $table = 'games_consoles';
    protected $fillable = ['id', 'title', 'short_title', 'active', 'order', 'company', 'logo', 'cover'];

    public function getConsolesForTable()
    {
            
        return $this::orderBy('order', 'asc')->get(array('id as code', 'title as label'));

    }

    public function getConsolesByGame($id = 0){

        if($id > 0){
            return $this::join('games_consoles_list', 'games_consoles_list.games_consoles_id', '=', 'games_consoles.id')
                        ->where('games_consoles_list.games_id', $id)
                        ->orderby('games_consoles.order', 'asc')
                        ->get(array('games_consoles.id as code', 'games_consoles.title as label'));
        }

    }

    public function getConsolesById($id = 0){

        if($id > 0){
            return $this::where('games_consoles.id', $id)
                        ->orderby('games_consoles.order', 'asc')
                        ->get(array('games_consoles.id as code', 'games_consoles.title as label'));
        }

    }

    public function getData($id)
    {
        return $this->select($this->fillable)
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
