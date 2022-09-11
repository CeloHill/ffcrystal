<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesLicenses extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_licenses';
    protected $fillable = ['id', 'title', 'desc', 'lp', 'boards', 'unlock', 'games_id', 'games_licenses_categories_id','created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return $this::where('games_licenses.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_licenses.title', 'asc')
                    ->limit(30)
                    ->get(['id as code', 'title as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
        }
    }    

    public function getByIdForTable($id){
        return $this::where('games_licenses.id', $id)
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
