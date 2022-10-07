<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesSummonsLevel extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_summons_level';
    protected $fillable = ['games_summons_level.id', 'games_summons_id', 'level', 'hp', 'mp', 'str', 'defense', 'magic', 'magic_defense', 'agility', 'luck', 'evasion', 'accuracy'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getBySummon($summon){
        return $this->where('games_summons_id', $summon)
                    ->select($this->fillable)
                    ->orderBy('level', 'asc')
                    ->get();
    }

    public function getLastId($level){
        if($level > 0){
            $retorno = $this::where('level', $level)
                            ->select($this->fillable)
                            ->orderBy('id', 'desc')
                            ->first();

            return $retorno['id'];
        }else{
            return false;
        }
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
