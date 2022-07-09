<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class NewsCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'news_categories';
    protected $fillable = ['id', 'title', 'active'];
    
    public function getCategoriesForTable()
    {
        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));
    }
    
    public function getCategoriesByNews($id = 0)
    {
        if($id > 0){
            return $this::join('news_categories_list', 'news_categories_list.news_categories_id', '=', 'news_categories.id')
                        ->where('news_categories_list.news_id', $id)
                        ->get(array('news_categories.id as code', 'news_categories.title as label'));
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
