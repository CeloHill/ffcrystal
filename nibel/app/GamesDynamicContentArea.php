<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesDynamicContentArea extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_dynamic_content_area';
    protected $fillable = ['id', 'title'];
    public $timestamps = false;
    

    public function getForTable()
    {
        return $this::orderby('title', 'asc')
                    ->limit(30)
                    ->get(['id as code', 'title as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getById($id){
        return $this->select(['id as code', 'title as label'])
                    ->where('id', $id)
                    ->first();
    }

    public function getByContentId($content){
        return $this->select(['id as code', 'title as label'])
                    ->where('games_dynamic_content_area_id', $content)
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
