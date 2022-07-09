<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesCharactersPortraits extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_characters_portraits';
    protected $fillable = ['id', 'games_characters_id', 'files_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByCharacter($character){
        return $this->where('games_characters_id', $character)
                    ->select('id', 'games_characters_id', 'files_id')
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
