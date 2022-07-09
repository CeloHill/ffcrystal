<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class News extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'news';
    protected $fillable = ['news.id', 'news.users_id', 'news.img_small', 'news.img_feature', 'news.title', 'news.description', 'news.body', 'news.tags', 'news.source_url', 'news.source_name', 'news.feature', 'news.views', 'news.active', 'news.posted_at'];

    public function getForAutocomplete($query)
    {

        return DB::table('news')
                 ->select('id as code', 'title as label')->where('title', 'LIKE',  '%' . $query . '%')
                 ->orWhere('games.alternative_titles', 'LIKE', $query . '%')
                 ->limit(30)
                 ->get();

    }    

    public function getData($id)
    {
        return DB::table('news')->select($this->fillable)
                                 ->where('news.id', $id)
                                 ->first();
    }

    public function getDataLastNews()
    {
        return DB::table('news')->select($this->fillable)
                                 ->where('news.active', 1)
                                 ->orderBy('news.id', 'DESC')
                                 ->first();
    }

    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('active', 1)
                        ->where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::where('active', 1)
                            ->orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
        }
    }

    public function getGameForTableList($id)
    {
        $games   = $this->where('id', $id)->get(['id', 'title']);
        $retorno = [];

        foreach ($games as $game) {
            $retorno[] = array('id' => $game->id, 'title' => $game->title, 'url' => array('game' => $game->id));
        }

        return $retorno;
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


}
