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

    public function getContent($game, $area, $character = 0){
        if($character == 0){
            $content   = $this->Db()->query('SELECT dc.* FROM games_dynamic_content dc, games_dynamic_content_areas a WHERE dc.games_id = ' . $game . ' AND a.games_dynamic_content_id = dc.id AND a.games_dynamic_content_area_id=' . $area);
        }else{
            // echo "SELECT dc.* FROM games_dynamic_content dc, games_dynamic_content_characters c WHERE  dc.games_id = " . $game . "  AND c.games_dynamic_content_id = dc.id AND c.games_characters_id = " . $character;
            $content   = $this->Db()->query("SELECT dc.* FROM games_dynamic_content dc, games_dynamic_content_characters c WHERE  dc.games_id = " . $game . "  AND c.games_dynamic_content_id = dc.id AND c.games_characters_id = " . $character);
        }
        $retorno   = $content->fetchAll(\PDO::FETCH_ASSOC);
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
