<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemMicropanelsFields extends Model
{
   
    protected $table = 'system_micropanels_fields';
    protected $fillable = ['id', 'system_micropanels_id', 'name', 'field', 'type', 'required', 'source', 'created_at', 'updated_at', 'deleted_at'];

    public function getMicropanelByTable($table)
    {
        return $this::where('table_name', '=', $table)->first();
    }

    public function getMicropanelFields($id)
    {
        return $this::where('system_micropanels_id', $id)->first();
    }


    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    
    public function getDataByMicropanel($id)
    {
        $sql = $this->select($this->fillable)
                    ->where('system_micropanels_id', $id)
                    ->orderBy('id', 'asc')
                    ->get();

        $retorno = [];
        foreach($sql as $data){
            $retorno[] = $data;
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

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
