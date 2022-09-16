<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesConfigs extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_configs';
    protected $fillable = ['id', 'games_id', 'map', 'icon_max_width', 'place_list_skills', 'currency', 'currency_symbol_position', 'skills_name', 'skills_name_singular', 'summons_name', 'summons_name_singular', 'magics_name', 'magics_name_singular', 'armors_name', 'armors_name_singular', 'hp_name', 'mp_name', 'ap_name', 'exp_name', 'icon_weapons', 'icon_armors', 'icon_accessories', 'icon_itens', 'place_list_magics', 'place_list_summons', 'place_list_weapons', 'json_weapons_list', 'json_itens_list', 'json_skills_list', 'json_magics_list', 'json_accessories_list', 'json_armors_list', 'json_enemies_list', 'json_licenses_list', 'qtd_characters_per_line', 'show_guide', 'sell_price_rule', 'created_at', 'updated_at', 'deleted_at'];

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
