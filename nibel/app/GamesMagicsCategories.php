<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesMagicsCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_magics_categories';
    protected $fillable = ['id', 'games_id', 'title', 'title_singular', 'description', 'icon'];

    public function getForTable()
    {
        return $this->orderby('title', 'asc')
                    ->get(['id as code', 'title as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this->where('id', $id)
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
