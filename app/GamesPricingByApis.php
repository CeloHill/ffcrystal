<?php

namespace App;

use App\Init\Init;

class GamesPricingByApis extends Init{

    private $table = 'games_pricing_by_apis';

    public function getDataByGame($game, $store = null)
    {   
        if (!empty($store)) {
            $sql = "SELECT p.*
                        FROM $this->table p
                        WHERE games_id = $game
                        AND store = '$store'
                        ORDER BY id DESC LIMIT 0,1";
        } else {
            $sql = "SELECT id, games_id, store, currency, discount_percent, initial, final, subscription, initial_formatted, final_formatted, subscription_formatted FROM ( 
                        (SELECT id, games_id, store, currency, discount_percent, initial, final, subscription, initial_formatted, final_formatted, subscription_formatted
                        FROM $this->table 
                        WHERE games_id = $game
                        AND store = 'steam'
                        ORDER BY id DESC LIMIT 0,1) UNION

                        (SELECT id, games_id, store, currency, discount_percent, initial, final, subscription, initial_formatted, final_formatted, subscription_formatted
                        FROM $this->table 
                        WHERE games_id = $game
                        AND store = 'psn'
                        ORDER BY id DESC LIMIT 0,1) UNION

                        (SELECT id, games_id, store, currency, discount_percent, initial, final, subscription, initial_formatted, final_formatted, subscription_formatted
                        FROM $this->table 
                        WHERE games_id = $game
                        AND store = 'iphone'
                        ORDER BY id DESC LIMIT 0,1) UNION

                        (SELECT id, games_id, store, currency, discount_percent, initial, final, subscription, initial_formatted, final_formatted, subscription_formatted
                        FROM $this->table 
                        WHERE games_id = $game
                        AND store = 'nintendo'
                        ORDER BY id DESC LIMIT 0,1)
                    ) as baseview ORDER BY id DESC";
        }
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
