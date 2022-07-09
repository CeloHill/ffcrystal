<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_categories';
    protected $fillable = ['id', 'title', 'active'];
    
    public function getCategoriesForTable()
    {
        return $this::where('active', 1)->orderby('title', 'asc')->get(array('id as code', 'title as label'));
    }
    
    public function getCategoriesByGame($id = 0)
    {
        if($id > 0){
            return $this::join('games_categories_list', 'games_categories_list.games_categories_id', '=', 'games_categories.id')
                        ->where('games_categories_list.games_id', $id)
                        ->get(array('games_categories.id as code', 'games_categories.title as label'));
        }
    }

    public function deleteCategoriesByGame($id)
    {
        if($id > 0){
            
        }
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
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

}
