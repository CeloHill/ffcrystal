<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getUser($id)
    {
        return $this::join('users_avatars', 'users.id', '=', 'users_avatars.users_id')
                    ->where('users.id', $id)
                    ->get(['users.id', 'users.name', 'users.password', 'users.birthday', 'users.sex', 'users.biografy', 'users.active', 'users.email', 'users_avatars.files_id'])->first();

    }

    public function getUsers(){
        return $this::orderby('users.id', 'desc')->limit(10)->get(['users.name','users.username', 'users.active']);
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
