<?php

namespace App;

use App\Init\Init;

class NowPlaying extends Init{

    private $table = 'nowplaying';

    public function get($id = null)
    {
        if($id > 0){
            $sql       = "SELECT games_id as id, 
                                 g.title, 
                                 g.url,
                                 CONCAT('{$this->getSite('url_api')}', f2.folder, f2.title) as iconUrl 
                            FROM  nowplaying np, games g 
                                LEFT JOIN files as f2 ON g.icon = f2.id
                            WHERE np.games_id = g.id 
                            AND np.users_id = $id
                            AND np.active = 1 
                            ORDER BY id DESC";
        }else{
            $sql       = "SELECT games_id as id, 
                                 g.title, 
                                 g.url,
                                 CONCAT('{$this->getSite('url_api')}', f2.folder, f2.title) as iconUrl 
                            FROM  nowplaying np, games g 
                                LEFT JOIN files as f2 ON g.icon = f2.id
                            WHERE np.games_id = g.id 
                            AND np.users_id = {$_SESSION['users_id']} 
                            AND np.active = 1 
                            ORDER BY id DESC";
        }
        // echo $sql; die();
        $registros = $this->Db()->query($sql);
        $retorno   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function add($game)
    {
        $this->remove();
        $sql = "INSERT INTO  nowplaying(users_id, games_id, active, created_at) VALUES (" . $_SESSION['users_id'] . ", $game, 1,  NOW())";
        $insert  = $this->Db()->prepare($sql);
        return $insert->execute();
    }

    public function remove()
    {
        $sql    = "UPDATE nowplaying SET active = 0 WHERE users_id = " . $_SESSION['users_id'] . " AND active = 1";
        $remove = $this->Db()->prepare($sql);
        return $remove->execute();
    }

}
