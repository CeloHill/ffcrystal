<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesItensCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_itens_categories';
    protected $fillable = ['id', 'title', 'title_singular', 'title_eng', 'description'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getDataById($id){
        return $this->select(['id as code', 'title as label'])
                    ->where('id', $id)
                    ->first();
    }

    public function getForTable()
    {
        return $this::orderby('title', 'asc')
                    ->get(['id as code', 'title as label']);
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
