<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSummonsItens extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_summons_itens';
    protected $fillable = ['id', 'games_summons_id', 'games_itens_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getBySummon($summon){
        return $this->where('games_summons_id', $summon)
                    ->join('games_itens', 'games_itens_id', '=', 'games_itens.id')
                    ->join('games', 'games_itens.games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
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
}
