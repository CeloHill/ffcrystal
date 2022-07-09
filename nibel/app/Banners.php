<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Banners extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'banners';
    protected $fillable = ['id', 'ad_code', 'width', 'height', 'views', 'clicks', 'link', 'title', 'description', 'url_media', 'active', 'pause', 'approved', 'refused', 'started_at', 'ended_at', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return $this::join('games', 'games_id', '=', 'games.id')
                    ->select(DB::raw("games_magics.id as code, CONCAT(games_magics.title, ' (', games.title, ')') as label"))
                    ->where('games_magics.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_magics.title', 'asc')->limit(30)->get();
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
        $getId = $this->where($fk, $id)->select(['id'])->get();
        foreach($getId as $dId){
            $this->deleteById($dId->id);
        }
    }

}
