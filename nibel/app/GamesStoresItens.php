<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesStoresItens extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
  protected $table = 'games_stores_itens';
  protected $fillable = ['id', 'games_stores_id', 'games_itens_id', 'price_buy', 'order', 'created_at', 'updated_at', 'deleted_at'];
    
  public function getData($id){
    return $this->select($this->fillable)
                ->where('id', $id)
                ->first();
  }

  public function getByStore($store){
    return $this->where('games_stores_id', $store)
                ->where('games_itens_id', '>', 0)
                ->join('games_itens', 'games_itens_id', '=', 'games_itens.id')
                // ->join('games', 'games_itens.games_id', '=', 'games.id')
                ->select(DB::raw("games_stores_itens.id, games_stores_itens.games_stores_id, games_stores_itens.order, games_stores_itens.games_itens_id, games_stores_itens.price_buy"))
                ->orderBy('order', 'asc')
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
