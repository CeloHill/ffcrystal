<?php

namespace App;

use App\Init\Init;

class GamesDynamicContent extends Init{

    private $table = 'games_dynamic_content';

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

    public function getContent($game, $area, $character = 0, $pos = 2){
        if($character == 0){
            $content   = $this->Db()->query('SELECT dc.* 
                                               FROM games_dynamic_content dc, games_dynamic_content_areas a, games g 
                                               WHERE ((dc.games_id = ' . $game . ' AND g.id = dc.games_id AND a.games_dynamic_content_area_id=' . $area . ') 
                                               OR (dc.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = ' . $game . ' AND a.games_dynamic_content_area_id=' . $area . '))
                                               AND a.games_dynamic_content_id = dc.id
                                               AND dc.pos = ' . $pos);
        }else{
            // echo "SELECT dc.* FROM games_dynamic_content dc, games_dynamic_content_characters c WHERE  dc.games_id = " . $game . "  AND c.games_dynamic_content_id = dc.id AND c.games_characters_id = " . $character;
            $content   = $this->Db()->query("SELECT dc.* 
                                               FROM games_dynamic_content dc, games_dynamic_content_characters c, games g
                                              WHERE ((dc.games_id = " . $game . " AND g.id = dc.games_id AND c.games_characters_id = " . $character . ") 
                                              OR (dc.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = " . $game . " AND c.games_characters_id = " . $character . "))
                                              AND c.games_dynamic_content_id = dc.id
                                              AND dc.pos = ' . $pos);
        }
        $retorno   = $content->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(a.id) as total 
                                        FROM $this->table a, games g 
                                       WHERE (a.games_id = $game AND g.id = a.games_id)
                                          OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)");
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
