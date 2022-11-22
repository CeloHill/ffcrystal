<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class UsersGamesListsGames extends Authenticatable
{
    protected $table = 'users_games_lists_games';
    protected $fillable = [
      'id', 'games_id', 'users_games_lists_id', 'users_id',
    ];

    public function getGamesIdFromAllUsersList($list)
    {
        return $this::join('users', 'users.id', '=', $this->table .'.users_id')
                    ->where($this->table .'.users_games_lists_id', $list)
                    ->select($this->table .'.games_id', $this->table .'.users_id', $this->table .'.users_games_lists_id', 'users.email', 'users.username')
                    ->get();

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
