<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UsersAvatars extends Authenticatable
{
    protected $table = 'users_avatars';
    protected $fillable = ['users_id', 'files_id'];

    public function getAvatarByUser($id)
    {
        if($id > 0){
            return $this::where('users_id', $id)->get('id');
        }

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
