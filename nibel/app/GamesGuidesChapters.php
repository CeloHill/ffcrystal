<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesGuidesChapters extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_guides_chapters';
    protected $fillable = ['id', 'games_guides_chapters_parent_id', 'games_id', 'files_id', 'name', 'description', 'order', 'active', 'created_at', 'updated_at', 'deleted_at'];
    
    public function getForAutocomplete($query)
    {
        return DB::table('games_guides_chapters')
                 ->select('id as code', 'name as label')
                 ->where('name', 'LIKE',  '%' . $query . '%')
                 ->limit(30)
                 ->get();
    } 

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $delete_chars = new GamesSkillsCharacters();
                $delete_chars->deleteByFK('games_skills_id', $registro);
                $delete_itens = new GamesSkillsItens();
                $delete_itens->deleteByFK('games_skills_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $delete_chars = new GamesSkillsCharacters();
            $delete_chars->deleteByFK('games_skills_id', $id);
            $delete_itens = new GamesSkillsItens();
            $delete_itens->deleteByFK('games_skills_id', $id);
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

    public function getGameForSelect()
    {
        return $this::where('games.active', 1)
                    ->leftJoin('games', 'games_id', '=', 'games.id')
                    ->orderBy('games.title', 'asc')
                    ->groupBy('games.title')
                    ->get(array('games.id as code', 'games.title as label'));
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getDataById($id){
        return $this::where('id', $id)
                    ->orderBy('name', 'asc')
                    ->get(['id as code', 'name as label']);

    }
    
    public function getChaptersForTableList($id)
    {
        $chapters   = $this->where('id', $id)->get(['id', 'name']);
        $retorno = [];

        foreach ($chapters as $chapter) {
            $retorno[] = array('id' => $chapter->id, 'title' => $chapter->name, 'url' => array('game' => $chapter->id));
        }

        return $retorno;
    }
}
