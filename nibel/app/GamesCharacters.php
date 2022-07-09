<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesCharacters extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_characters';
    protected $fillable = ['id', 'games_id', 'games_characters_race_id', 'games_system_jobs_id', 'games_characters_parent_id', 'games_characters_jobs_id', 'games_characters_categories_id', 'games_weapons_categories_id', 'people_id', 'name', 'name_jp', 'quote', 'birthplace', 'birthdate', 'age', 'blood', 'height', 'weight', 'biography', 'dub_jp', 'dub_eng', 'dub_pt', 'img_mini', 'img_list', 'img_profile', 'order', 'active'];
    
    public function getCharactersForTable($withGames = false, $game = 0){
        if($withGames){
            if($game > 0){
                return $this::join('games', 'games_id', '=', 'games.id')
                            ->where('games.id', '=', $game)
                            ->select(DB::raw("games_characters.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                            ->orderby('name', 'asc')->get();
            }else{
                return $this::join('games', 'games_id', '=', 'games.id')
                            ->select(DB::raw("games_characters.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                            ->orderby('name', 'asc')->get();
            }
        }else{
            return $this::orderby('name', 'asc')->get(array('id as code', 'name as label'));
        }

    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', $this->table . '.name', DB::raw("CONCAT(name, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Personagem" as type'), $this->table . '.img_mini as poster')
                 ->where('name', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getForAutocomplete($query){

        return DB::table('games_characters')
                 ->join('games', 'games_characters.games_id', '=', 'games.id')
                 ->select(DB::raw("games_characters.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                 ->where('games_characters.name', 'LIKE',  '%' . $query . '%')
                 ->limit(30)
                 ->get();

    }  

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getGameTableFilter($id)
    {
        $game = $this->where('games.id', $id)
                     ->rightJoin('games', 'games_id', '=', 'games.id')
                     ->get(['games.id', 'games.title']);

        $retorno[] = array('id' => $game->get('id'), 'title' => $game->get('title'), 'url' => array('game' => $game->get('id')));

        return $retorno;
    }

    public function getCharactersById($id = 0, $withGames = false){
        if($id > 0){
            if($withGames){
                return $this::where('games_characters.id', $id)
                            ->join('games', 'games_id', '=', 'games.id')
                            ->select(DB::raw("games_characters.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                            ->get();
            }else{
                return $this::where('id', $id)->get(array('id as code', 'name as label'));
            }
        }
    }

    public function getGamesCharactersByNews($id)
    {
        return $this::join('news_games_characters', 'games_characters_id', '=', 'games_characters.id')
                    ->join('games', 'games_id', '=', 'games.id')
                    ->where('news_games_characters.news_id', '=', $id)
                    ->select(DB::raw("games_characters.id as code, CONCAT(name, ' (', games.title, ')') as label"))
                    ->orderby('name', 'asc')->get();
    }

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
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



}
