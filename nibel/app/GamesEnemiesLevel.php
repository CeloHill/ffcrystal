<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesEnemiesLevel extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies_level';
    protected $fillable = ['games_enemies_level.id', 'games_enemies_id', 'level', 'mp', 'hp', 'str', 'vit', 'mag', 'spr', 'spd', 'eva', 'exp', 'devour'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByEnemy($enemy){
        return $this->where('games_enemies_id', $enemy)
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
