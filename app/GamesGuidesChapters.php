<?php

namespace App;

use App\Init\Init;

class GamesGuidesChapters extends Init{

    private $table = 'games_guides_chapters';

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

    public function getFullMenu($game){
        $retornoSql   = $this->Db()->query("SELECT p.id, p.name, p.description, c.name as chapter, p.order FROM games_guides_pages p 
                                                LEFT JOIN games_guides_chapters c
                                                ON c.id = p.games_guides_chapters_id
                                            WHERE p.active = 1 AND p.games_id = $game
                                            ORDER BY c.`order` ASC, p.`order` * 1 ASC");
        $retorno       = $retornoSql->fetchAll(\PDO::FETCH_ASSOC);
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

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game AND active = 1");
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
