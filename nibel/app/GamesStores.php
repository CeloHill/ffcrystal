<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesStores extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_stores';
    protected $fillable = ['id', 'title', 'desc', 'games_id', 'games_locations_id','created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return $this::where('games_stores.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_stores.title', 'asc')
                    ->limit(30)
                    ->get(['id as code', 'title as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::where('games_stores.id', $id)
                    ->get(['id as code', 'title as label']);
    }

    public function getForTable(){
        return $this::get(['id as code', 'title as label']);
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

    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }
}
