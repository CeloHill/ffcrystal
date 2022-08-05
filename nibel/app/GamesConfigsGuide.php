<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesConfigsGuide extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_configs_guide';
    protected $fillable = ['id', 'games_configs_id', 'characters', 'enemies', 'armors', 'skills', 'weapons', 'accessories', 'magics', 'summons', 'items', 'locations', 'jobs', 'pages'];

    public function getForTable($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
                    ->where('games_itens.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_itens.title', 'asc')->limit(30)->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getDataByGamesConfigs($id){
        return $this->select($this->fillable)
                    ->where('games_configs_id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
                    ->where('games_itens.id', $id)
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
