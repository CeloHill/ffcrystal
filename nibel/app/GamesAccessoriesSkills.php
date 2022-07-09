<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesAccessoriesSkills extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_accessories_skills';
    protected $fillable = ['id', 'games_accessories_id', 'games_skills_id'];
    public $timestamps = false;
    
    public function getByAccessory($accessory)
    {
        return $this->where('games_accessories_id', $accessory)
                    ->join('games_skills', 'games_skills_id', '=', 'games_skills.id')
                    ->join('games', 'games_skills.games_id', '=', 'games.id')
                    ->select(DB::raw("games_skills.id as code, CONCAT(games_skills.title, ' (', games.title, ')') as label"))
                    ->get();
    }
    
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
