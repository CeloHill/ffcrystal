<?php

namespace App;

use App\Init\Init;

class Trophies extends Init{

    private $table = 'trophies';

    public function getData($id)
    {
        $sql       = "SELECT t.*, ty.name as type, g.url, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img 
                      FROM trophies t
                      LEFT JOIN files as f ON t.image = f.id, trophies_types ty,
                      games g
                      WHERE ty.id = t.trophies_types_id 
                      AND t.id = $id
                      AND g.id = t.games_id
                      ORDER BY t.order ASC LIMIT 0, 1";
        $registros = $this->Db()->query($sql);
        $retorno   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function get($game)
    {
        $sql       = "SELECT t.*, ty.name as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img 
                      FROM trophies t
                      LEFT JOIN files as f ON t.image = f.id, trophies_types ty 
                      WHERE ty.id = t.trophies_types_id 
                      AND games_id = $game
                      ORDER BY t.order ASC LIMIT 0, 1000";
        $registros = $this->Db()->query($sql);
        $retorno   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }
}