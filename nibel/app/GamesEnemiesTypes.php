<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesEnemiesTypes extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_enemies_types';
    protected $fillable = ['id', 'title', 'icon'];
    
    public function getEnemiesTypesForTable()
    {
        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getEnemiesTypesById($id = 0)
    {
        return $this::where('id', $id)->get(array('id as code', 'title as label'));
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
