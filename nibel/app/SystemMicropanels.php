<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemMicropanels extends Model
{
   
    protected $table = 'system_micropanels';
    protected $fillable = ['id', 'title', 'subtitle', 'table_name', 'primary_key', 'field', 'field_2', 'active', 'created_at', 'updated_at'];

    public function getMicropanelByTable($table)
    {
        return $this::where('table_name', '=', $table)->first();
    }

    public function getMicropanel($id)
    {
        return $this::find($id)->first();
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

}
