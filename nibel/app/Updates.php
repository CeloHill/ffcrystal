<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Updates extends Authenticatable
{
    protected $table = 'updates';
    protected $fillable = ['id', 'updates_templates_id', 'users_id', 'vars', 'link', 'img', 'icon', 'fk_table', 'fk', 'created_at', 'updated_at', 'deleted_at'];

    
    public function getByFKData($table, $id)
    {
        return $this->where('fk_table', $table)
                    ->where('fk', $id)
                    ->get();
    }

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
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
