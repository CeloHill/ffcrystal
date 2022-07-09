<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesGuidesPagesLocations extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_guides_pages_locations';
    protected $fillable = ['id', 'games_guides_pages_id', 'games_locations_id'];
    public $timestamps = false;
    
    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByPage($page){
        return $this->where('games_guides_pages_id', $page)
                    ->join('games_locations', 'games_locations_id', '=', 'games_locations.id')
                    ->join('games', 'games_locations.games_id', '=', 'games.id')
                    ->select(DB::raw("games_locations.id as code, CONCAT(games_locations.title, ' (', games.title, ')') as label"))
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
