<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GamesArmorsCategories extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'games_armors_categories';
    protected $fillable = ['games_armors_categories.id', 'title', 'title_eng', 'icon'];
    
    public function getForAutocomplete($query)
    {
        return DB::table('games_armors_categories')
                 ->select('id as code', 'title as label')->where('title', 'LIKE',  '%' . $query . '%')
                 ->orWhere('title_eng', 'LIKE', $query . '%')
                 ->limit(30)
                 ->get();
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

    public function getArmorsCategoriesByJob($job){
        return $this::join('games_system_jobs_armors', 'games_system_jobs_armors.games_armors_categories_id', '=', 'games_armors_categories.id')
                    ->where('games_system_jobs_armors.games_system_jobs_id', $job)
                    ->get(array('games_armors_categories.id as code', 'games_armors_categories.title as label'));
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

    public function getForTable()
    {
        return $this::select(DB::raw("id as code, title as label"))
                    ->orderby('title', 'asc')->get();
    }

}
