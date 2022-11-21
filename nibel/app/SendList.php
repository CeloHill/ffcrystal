<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SendList extends Model
{
   
    protected $table = 'send_list';
    protected $fillable = ['id', 'users_id', 'send_list_status_id', 'email', 'subject', 'body', 'text', 'sent_at', 'created_at', 'updated_at', 'deleted_at'];

    public function addToList ($user, $email, $subject, $body) {
        $this->create();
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
