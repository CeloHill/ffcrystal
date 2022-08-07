<?php

namespace App;

use App\Init\Init;

class GamesPricingByApis extends Init{

    private $table = 'games_pricing_by_apis';

    public function getDataByGame($game, $store)
    {   
        $sql     = "SELECT p.*
                    FROM $this->table p
                    WHERE games_id = $game
                    AND store = '$store'
                    ORDER BY id DESC LIMIT 0,1";
        $game    = $this->Db()->query($sql);

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;   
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
