<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesLicensesCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_licenses_categories';
    protected $fillable = ['id', 'title', 'games_id', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query, $game = 0)
    {
        $resultados = $this::join('games', 'games_licenses_categories.games_id', '=', 'games.id')
                    ->select(DB::raw("games_licenses_categories.id as code, CONCAT(games_licenses_categories.title, ' (', games.title, ')') as label"))
                    ->where('games_licenses_categories.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_licenses_categories.title', 'asc');

        if($game > 0){
            $resultados =  $resultados->where('games_licenses_categories.games_id', '=',  $game)->limit(30)->get();
        }else{
          $resultados =  $resultados->limit(30)->get();
        }
        
        return $resultados;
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

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::where('games_licenses_categories.id', $id)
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
