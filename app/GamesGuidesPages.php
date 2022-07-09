<?php

namespace App;

use App\Init\Init;

class GamesGuidesPages extends Init{

    private $table = 'games_guides_pages';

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

    public function getContent($game, $id){
        if($id == null){
            $page     = $this->Db()->query("SELECT *, 
            (SELECT name FROM games_guides_pages p2 WHERE p2.order > p.order AND p2.active = 1 ORDER BY p2.order ASC LIMIT 0, 1) as next_name,
            (SELECT id   FROM games_guides_pages p2 WHERE p2.order > p.order AND p2.active = 1 ORDER BY p2.order ASC LIMIT 0, 1) as next_id,
            (SELECT name FROM games_guides_pages p2 WHERE p2.order < p.order AND p2.active = 1 ORDER BY p2.order DESC LIMIT 0, 1) as prev_name,
            (SELECT id   FROM games_guides_pages p2 WHERE p2.order < p.order AND p2.active = 1 ORDER BY p2.order DESC LIMIT 0, 1) as prev_id
            FROM games_guides_pages p WHERE p.games_id = $game ORDER BY `order` ASC LIMIT 0, 1");
        }else{
            $page     = $this->Db()->query("SELECT *, 
            (SELECT name FROM games_guides_pages p2 WHERE p2.order > p.order AND p2.active = 1 ORDER BY p2.order ASC LIMIT 0, 1) as next_name,
            (SELECT id   FROM games_guides_pages p2 WHERE p2.order > p.order AND p2.active = 1 ORDER BY p2.order ASC LIMIT 0, 1) as next_id,
            (SELECT name FROM games_guides_pages p2 WHERE p2.order < p.order AND p2.active = 1 ORDER BY p2.order DESC LIMIT 0, 1) as prev_name,
            (SELECT id   FROM games_guides_pages p2 WHERE p2.order < p.order AND p2.active = 1 ORDER BY p2.order DESC LIMIT 0, 1) as prev_id
            FROM games_guides_pages p WHERE p.games_id = $game AND p.id = $id");
        }
        $retorno  = $page->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0]) ? $retorno[0] : '');
    }

    public function getLocations($id = null){
        $page     = $this->Db()->query("SELECT pl.*, l.title as local FROM games_guides_pages_locations pl, games_locations l WHERE pl.games_locations_id = l.id AND games_guides_pages_id = $id");
        $retorno  = $page->fetchAll(\PDO::FETCH_ASSOC);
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

    public function updateViews($game, $id)
    {
        if($id == null){
            $page     = $this->Db()->query("SELECT id FROM $this->table WHERE games_id = $game ORDER BY `order` ASC LIMIT 0, 1");
            $getId  = $page->fetchAll(\PDO::FETCH_ASSOC);
            $id = $getId[0]['id'];
        }
        $sql = "UPDATE games_guides_pages SET views = (@cur_value := views) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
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
