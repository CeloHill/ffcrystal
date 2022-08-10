<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PollsOptions extends Model
{
    protected $table = 'polls_options';
    protected $fillable = ['id', 'polls_id', 'users_id', 'text_option', 'order', 'created_at', 'deleted_at', 'updated_at'];

    public function getOptionsByPoll($id){

        return $this::where('polls_id', $id)->select($this->fillable)->orderBy('order', 'asc')->get();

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
