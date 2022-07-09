<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesFolders extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_folders';
    protected $fillable = ['id', 'games_id', 'characters_text_1', 'characters_text_2', 'characters_text_3', 'characters_img', 'enemies_text_1', 'enemies_text_2', 'enemies_text_3', 'enemies_img', 'libraries_text_1', 'libraries_text_2', 'libraries_text_3', 'libraries_img', 'magics_text_1', 'magics_text_2', 'magics_text_3', 'magics_img', 'armors_text_1', 'armors_text_2', 'armors_text_3', 'armors_img', 'locations_text_1', 'locations_text_2', 'locations_text_3', 'locations_img', 'items_text_1', 'items_text_2', 'items_text_3', 'items_img', 'sinopse_img', 'created_at', 'updated_at', 'deleted_at'];

    public function getForTable($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
                    ->where('games_itens.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_itens.title', 'asc')->limit(30)->get();
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_itens.id as code, CONCAT(games_itens.title, ' (', games.title, ')') as label"))
                    ->where('games_itens.id', $id)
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
    
    public function getGameForSelect(){
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }

}
