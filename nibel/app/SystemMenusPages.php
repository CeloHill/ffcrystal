<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemMenusPages extends Model
{
   
    protected $table = 'system_menus_pages';

    public function getSystemMenusForTable(){

        return $this::orderby('id', 'desc')->get(array('id as code', 'title as label'));

    }

    public function getPage($id){
        return $this::join('system_menus', 'system_menus.id', '=', 'system_menus_pages.system_menus_id')
                    ->where('system_menus_pages.id', $id)
                    ->get(['system_menus_pages.id', 'system_menus_pages.users_id', 'system_menus_pages.system_menus_id', 'system_menus_pages.title', 'system_menus_pages.subtitle', 'system_menus_pages.actions', 'system_menus_pages.title_singular', 'system_menus_pages.search_placeholder', 'system_menus_pages.api_main_url', 'system_menus_pages.api_form_url', 'system_menus_pages.active', 'system_menus.title as system_menus_title'])->first();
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
