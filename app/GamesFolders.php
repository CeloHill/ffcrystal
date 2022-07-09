<?php

namespace App;

use App\Init\Init;

class GamesFolders extends Init{

    private $table = 'games_folders';

    public function getDataByGame($game)
    {   
        $sql     = "SELECT f.*, CONCAT('" . $this->getSite('url_api') . "', f1.folder, f1.title) as img_characters, 
                                CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as img_enemies, 
                                CONCAT('" . $this->getSite('url_api') . "', f3.folder, f3.title) as img_sinopse,
                                CONCAT('" . $this->getSite('url_api') . "', f4.folder, f4.title) as img_library 
                    FROM $this->table f
                    LEFT OUTER JOIN files as f1 ON f.characters_img = f1.id 
                    LEFT OUTER JOIN files as f2 ON f.enemies_img = f2.id 
                    LEFT OUTER JOIN files as f3 ON f.sinopse_img = f3.id 
                    LEFT OUTER JOIN files as f4 ON f.libraries_img = f4.id 
                    WHERE games_id = " . $game;
        $game    = $this->Db()->query($sql);

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        if(count($retorno) > 0){
            return $retorno[0];
        }else{
            return $retorno;   
        }
    }

    public function countData($game){
        $sql     = "SELECT COUNT(*) as weapons,
                           (SELECT COUNT(*) FROM games_characters WHERE games_id = $game) as characters, 
                           (SELECT COUNT(*) FROM games_enemies WHERE games_id = $game) as enemies, 
                           (SELECT COUNT(*) FROM files_games WHERE games_id = $game) as libraries 
                    FROM games_weapons
                    WHERE games_id = " . $game;
        $game    = $this->Db()->query($sql);

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];

    }
}
