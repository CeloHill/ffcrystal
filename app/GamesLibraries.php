<?php

namespace App;

use App\Init\Init;

class GamesLibraries extends Init{

    private $table = 'files_games';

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

    public function getByGame($game, $limit){
        $sql           = "SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url, description, f.id 
                          FROM $this->table g,
                               files f 
                          WHERE games_id = $game
                          AND	g.files_id = f.id
                          AND   (g.files_path_id = 1
                          OR g.files_path_id = 2)
                          ORDER BY f.id DESC 
                          LIMIT 0, $limit";
        $personagens   = $this->Db()->query($sql);
        $retorno       = $personagens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game, $path = null){
        if(!empty($path)){
            $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE files_path_id = $path AND games_id = $game");
        }else{
            $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game");
        }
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
