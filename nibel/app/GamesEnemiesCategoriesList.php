<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesEnemiesCategoriesList extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies_categories_list';
    protected $fillable = ['id', 'games_enemies_id', 'games_enemies_categories_id'];
    
    public function getData($id){
      return $this->select($this->fillable)
                  ->where('id', $id)
                  ->first();
    }

    public function getByEnemy($enemy){
        return $this->where('games_enemies_id', $enemy)
                    ->join('games_enemies_categories', 'games_enemies_categories_id', '=', 'games_enemies_categories.id')
                    // ->join('games', 'games_itens.games_id', '=', 'games.id')
                    ->select(DB::raw("games_enemies_categories.id as code, games_enemies_categories.name as label"))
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
