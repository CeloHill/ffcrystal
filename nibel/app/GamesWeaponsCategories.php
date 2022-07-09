<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesWeaponsCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_weapons_categories';
    protected $fillable = ['id', 'title', 'title_eng'];
    
    public function getWeaponsCategoriesForTable()
    {
        return $this::orderby('title', 'asc')->get(array('id as code', 'title as label'));
    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getWeaponsCategoriesById($id = 0)
    {
        return $this::where('id', $id)->get(array('id as code', 'title as label'));
    }


    public function getWeaponsCategoriesByJob($job)
    {
        return $this::join('games_system_jobs_weapons', 'games_system_jobs_weapons.games_weapons_categories_id', '=', 'games_weapons_categories.id')
                    ->where('games_system_jobs_weapons.games_system_jobs_id', $job)
                    ->get(array('games_weapons_categories.id as code', 'games_weapons_categories.title as label'));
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

}
