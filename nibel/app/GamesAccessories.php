<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\GamesAccessoriesBuy;
use App\GamesAccessoriesFind;

class GamesAccessories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_accessories';
    protected $fillable = ['games_accessories.id', 'games_id', 'title', 'image', 'icon', 'description', 'price', 'acquire', 'effect', 'purchase_note'];
    
    public function getForAutocomplete($query, $game = 0)
    {
        $resultados = $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_accessories.id as code, CONCAT(games_accessories.title, ' (', games.title, ')') as label"))
                    ->where('games_accessories.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_accessories.title', 'asc');
        if($game > 0){
            $resultados =  $resultados->where('games_accessories.games_id', '=',  $game)->limit(30)->get();
        }else{
            $resultados =  $resultados->limit(30)->get();
        }

        return $resultados;
    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', DB::raw($this->table . ".title as name, CONCAT(" . $this->table . ".title, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Acessórios" as type'), $this->table . '.image as poster')
                 ->where($this->table . '.title', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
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
                $delete_buy = new GamesAccessoriesBuy();
                $delete_buy->deleteByFK('games_accessories_id', $registro);
                $delete_find = new GamesAccessoriesFind();
                $delete_find->deleteByFK('games_accessories_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_buy = new GamesAccessoriesBuy();
            $delete_buy->deleteByFK('games_accessories_id', $id);
            $delete_find = new GamesAccessoriesFind();
            $delete_find->deleteByFK('games_accessories_id', $id);
            return $this->where('id', $id)->delete();
        }
    }

    public function deleteByFK($fk, $id)
    {
        $getId = $this->where($fk, $id)->select(['id'])->get();
        foreach($getId as $dId){
            $this->deleteById($dId->id);
        }
    }

    
    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }


}
