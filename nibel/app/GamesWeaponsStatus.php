<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesWeaponsStatus extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_weapons_status';
    protected $fillable = ['id', 'games_id', 'games_weapons_id', 'disease', 'vanish', 'bubble', 'x_zone', 'ko', 'petrify', 'stone', 'stop', 'doom', 'confuse', 'sleep', 'reverse', 'slow', 'disable', 'immobilize', 'silence', 'blind', 'poison', 'oil', 'sap', 'hp_critical', 'lure', 'reflect', 'protect', 'shell', 'haste', 'bravery', 'faith', 'invisible', 'regen', 'float', 'berserk', 'buble', 'libra', 'created_at', 'updated_at', 'deleted_at'];
    
    public function getData($id){
      return $this->select($this->fillable)
                  ->where('id', $id)
                  ->first();
  }

  public function getByWeapon($weapon){
      return $this->where('games_weapons_id', $weapon)
                  ->select($this->fillable)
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

}
