<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NewsCategoriesList extends Model
{
    protected $table = 'news_categories_list';
    protected $fillable = ['news_id', 'news_categories_id'];

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function deleteById($id)
    {
        return $this->where('id', $id)->delete();
    }


}
