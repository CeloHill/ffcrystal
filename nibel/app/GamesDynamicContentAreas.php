<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesDynamicContentAreas extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_dynamic_content_areas';
    protected $fillable = ['id', 'games_dynamic_content_id', 'games_dynamic_content_area_id'];
    public $timestamps = false;
    

    public function getForTable()
    {
        return $this::orderby('title', 'asc')
                    ->limit(30)
                    ->get(['id as code', 'title as label']);
    }

    public function getByContent($content){
        return $this->where('games_dynamic_content_id', $content)
                    ->join('games_dynamic_content_area', 'games_dynamic_content_area_id', '=', 'games_dynamic_content_area.id')
                    ->select(DB::raw("games_dynamic_content_area.id as code, games_dynamic_content_area.title as label"))
                    ->get();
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

            
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }
}
