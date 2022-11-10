<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesItens extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_itens';
    protected $fillable = ['games_itens.id', 'games_id', 'icon', 'order', 'description_eng', 'games_itens_categories_id', 'games_itens_targets_id', 'title', 'image', 'description', 'acquire', 'objective', 'objective_eng', 'price_buy', 'price_sell', 'effect', 'effect_level', 'power', 'duplications_unit', 'purchase_note', 'find_note', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query, $game = 0)
    {
        $resultados = $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
                    ->where('games_itens.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_itens.title', 'asc');


        if($game > 0){
            $resultados =  $resultados->where('games_itens.games_id', '=',  $game)->limit(30)->get();
        }else{
            $resultados =  $resultados->limit(30)->get();
        }

        return $resultados;
    }

    public function mention($query)
    {
        return $this::join('games', $this->table . '.games_id', '=', 'games.id')
                 ->select($this->table . '.id', DB::raw($this->table . ".title as name, CONCAT(" . $this->table . ".title, ' (', games.title, ')') as title, false as selected"), 'games.url', DB::raw('"Item" as type'), $this->table . '.image as poster')
                 ->where($this->table . '.title', 'LIKE',  '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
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
                $delete_buy = new GamesItensBuy();
                $delete_buy->deleteByFK('games_itens_id', $registro);
                $delete_find = new GamesItensFind();
                $delete_find->deleteByFK('games_itens_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_buy = new GamesItensBuy();
            $delete_buy->deleteByFK('games_itens_id', $id);
            $delete_find = new GamesItensFind();
            $delete_find->deleteByFK('games_itens_id', $id);
        return $this->where('id', $id)->delete();
        }
    }

    public function deleteByFK($fk, $id)
    {
        // echo "$fk - $id"; die();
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
