<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesElements extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_elements';
    protected $fillable = ['games_elements.id', 'title', 'alternative_titles', 'description','created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return $this::where('games_elements.title', 'LIKE', '%' . $query . '%')
                    ->orderby('games_elements.title', 'asc')
                    ->limit(30)
                    ->get(['id as code', 'title as label']);
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getByIdForTable($id){
        return $this::where('games_elements.id', $id)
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

}
