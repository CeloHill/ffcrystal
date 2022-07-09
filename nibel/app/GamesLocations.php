<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesLocations extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_locations';
    protected $fillable = ['games_locations.id', 'games_locations.games_id', 'games_locations.games_locations_types_id', 'games_locations.games_locations_parent_id', 'games_locations.title', 'games_locations.description', 'games_locations.map_top', 'games_locations.map_left', 'games_locations.body', 'games_locations.img', 'games_locations.division'];

    public function getLocationsForTable(){

        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));

    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', DB::raw($this->table . ".title as name, CONCAT(" . $this->table . ".title, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Local" as type'), $this->table . '.img as poster')
                 ->where($this->table . '.title', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getLocationsByGame($id = 0){

        if($id > 0){
            return $this::join('games', 'games.games_series_id', '=', 'games_series.id')
                        ->where('games.id', $id)
                        ->get(array('games_series.id as code', 'games_series.title as label'));
        }

    }

    public function getLocationsById($id = 0){

        if($id > 0){
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->where('games_locations.id', $id)
                        ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                        ->get();
        }

    }

    public function getGamesLocationsByNews($id = 0){

        if($id > 0){
            return $this::join('news_games_locations', 'games_locations_id', '=', 'games_locations.id')
                        ->join('games', 'games_id', '=', 'games.id')
                        ->where('news_games_locations.news_id', $id)
                        ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                        ->get();
        }

    }

    public function getForAutocomplete($query, $game = 0)
    {
        if($game > 0){
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                        ->where('games_locations.games_id', '=',  $game)
                        ->where('games_locations.title', 'LIKE',  '%' . $query . '%')
                        ->limit(30)
                        ->get();
        }else{
            return $this::join('games', 'games_id', '=', 'games.id')
                        ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
                        ->where('games_locations.title', 'LIKE',  '%' . $query . '%')
                        ->limit(30)
                        ->get();
        }
    }  

    public function getData($id){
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

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }

}
