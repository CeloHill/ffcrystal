<?php

namespace App;

use App\Init\Init;

class GamesSoundtracks extends Init{

    private $table = 'games_soundtracks';

    public function getList($page = 1, $pageSize = 20, $filter = [])
    {
        if($page == 0  || $page == 1){
            $inicio = 0;
            $pagina = 1;
        }else{
            $pagina = $page;
            $inicio = (($pageSize * $pagina) - $pageSize);
        }

        $personagens   = $this->Db()->query("SELECT * FROM $this->table ORDER BY id DESC LIMIT $inicio, $pageSize");
        $retorno       = $personagens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCharactersByGame($game){
        $personagens   = $this->Db()->query("SELECT * FROM $this->table WHERE games_id = $game ORDER BY `order` ASC");
        $retorno       = $personagens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }

    public function getDataById($id, $fields = '')
    {
        if(empty($fields)){
            $game    = $this->Db()->query("SELECT * FROM $this->table WHERE id = " . $id);
        }else{
            $game    = $this->Db()->query("SELECT $fields FROM $this->table WHERE id = " . $id);
        }

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);    
        return $retorno[0];
    }
}
