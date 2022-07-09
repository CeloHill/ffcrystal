<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SearchConsole extends Model
{
   
    protected $table = 'search_console';

    public function getSystemMenusForTable(){

        return $this::orderby('id', 'desc')->get(array('id as code', 'title as label'));

    }

    public function getTotalSearches()
    {
        return $this::select(DB::raw('COUNT(id) as searches'))->get(['searches']);
    }

    public function getSystemMenusOnly(){

        return $this::orderby('system_menus_parent', 'asc')->whereRaw('id NOT IN (SELECT system_menus_parent FROM system_menus)')->get(array('id as code', 'title as label'));

    }

    public function getSystemMenusWithParents(){

        return $this::orderby('system_menus_parent', 'asc')->get(array('id as code', 'title as label', 'system_menus_parent'));

    }

    public function getMenu($id){
        return $this::join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                    ->where('system_menus.id', $id)
                    ->get(['system_menus.id', 'system_menus.users_id', 'system_menus.system_modules_id', 'system_menus.system_menus_parent', 'system_menus.title', 'system_menus.icone', 'system_menus.url', 'system_menus.description', 'system_menus.order', 'system_menus.model', 'system_menus.active', 'system_modules.title as system_modules_title'])->first();
    }

    public function getMostSearchedTerms()
    {
        return $this::select('query', DB::raw('COUNT(id) as count'))
                    ->groupBy('query')
                    ->orderBy('count', 'DESC')
                    ->limit(10)
                    ->get(['query', 'count']);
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
