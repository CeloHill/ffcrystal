<?php

namespace App;

use App\Init\Init;

class GamesAccessories extends Init{

    private $table = 'games_accessories';

    public function getProfile($id){
        $sql   = $this->Db()->query("SELECT a.*, a.icon, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon
                                    FROM $this->table a
                                    LEFT JOIN files as icon_f ON a.icon = icon_f.id,
                                    games_configs conf
                                    LEFT JOIN files as icon_f2 ON conf.icon_accessories = icon_f2.id
                                    WHERE a.id = $id");

        $retorno     = $sql->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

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

    public function getAccessoriesByGame($game, $query = null, $pageSize = QTDPORPAGINA, $id = null, $filter = null){

        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        $_WHERE = '';
        if(!empty($query)){
            $_WHERE = " AND (a.title LIKE '%" . $query . "%' 
                         OR a.description LIKE '%" . $query . "%' 
                         OR a.purchase_note LIKE '%" . $query . "%'
                         OR a.acquire LIKE '%" . $query . "%'
                         OR a.elemental_boost LIKE '%" . $query . "%'
                         OR a.elemental_halved LIKE '%" . $query . "%'
                         OR a.elemental_nullify LIKE '%" . $query . "%'
                         OR a.elemental_absorved LIKE '%" . $query . "%'
                         OR a.effect LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR a.price = " . $query . "
                            OR a.evade = " . $query . "
                            OR a.magic_evade = " . $query . "
                            OR a.magic_defense = " . $query . "
                            OR a.defense = " . $query . "
                            OR a.strength = " . $query . "
                            OR a.speed = " . $query . "
                            OR a.spirit = " . $query . "
                            OR a.magic = " . $query;
            }
            $_WHERE .= ")";
        }
        if(!empty($id)){
            $_WHERE .= " AND a.id = $id";
        }
        if(!empty($filter)){
            $_WHERE .= $filter;
        }
        
        $principal   = $this->Db()->query("SELECT a.*, a.icon, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon
                                            FROM $this->table a
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_accessories = icon_f2.id
                                            WHERE a.games_id = $game
                                            AND a.games_id = conf.games_id
                                            $_WHERE 
                                            " . $this->getOrder('ORDER BY a.title ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");

        $total    = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table a 
                                        WHERE games_id = $game $_WHERE");

        $retorno['list']   = $principal->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['count']  = $total->fetchAll(\PDO::FETCH_ASSOC)[0];
        return $retorno;
    }

    
    private function getOrder($default, $table_sigla = ''){
        $retorno = '';
        $_order  = 'asc';
        $_table  = $this->table;
        if(!empty($table_sigla)){
            $_table = $table_sigla;
        }
        
        if(defined('ORDER')){
            $_order  = ORDER;
        }

        if(defined('ORDERBY') && $this->checkColumn($this->table, ORDERBY)){
            $retorno = 'ORDER BY ' . $_table . '.' . ORDERBY . ' ' . $_order;
            return $retorno;
        }else{
            return $default;
        }
    }

    public function getBuyLocationsByAccessory($accessory){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_accessories_buy b, games_locations l WHERE b.games_locations_id =  l.id AND b.games_accessories_id = " . $accessory);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getFindLocationsByAccessory($accessory){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_accessories_find f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_accessories_id = " . $accessory);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCompatibilityByAccessory($accessory){
        // echo "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_accessories_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_accessories_id = " . $accessory;
        $locations   = $this->Db()->query("SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_accessories_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_accessories_id = " . $accessory . " ORDER BY l.order ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStartersByAccessory($accessory){
        // echo "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_accessories_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_accessories_id = " . $accessory;
        $locations   = $this->Db()->query("SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_accessories_starters a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_accessories_id = " . $accessory . " ORDER BY l.order ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMorphEnemyListByAccessory($accessory){
        $sql         = "SELECT e.name, e.id, games_enemies_types_id 
                          FROM games_enemies e, games_enemies_accessories_morph a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_accessories_id = " . $accessory . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStealEnemyListByAccessory($accessory){
        $sql         = "SELECT e.name, e.id, games_enemies_types_id 
                          FROM games_enemies e, games_enemies_accessories_steal a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_accessories_id = " . $accessory . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDropEnemyListByAccessory($accessory){
        $sql         = "SELECT e.name, e.id, games_enemies_types_id 
                          FROM games_enemies e, games_enemies_accessories_drop a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_accessories_id = " . $accessory . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }    

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT (COUNT(a.id)+(SELECT COUNT(ar.id) as total_to_remaster 
                                                            FROM $this->table ar
                                                            LEFT JOIN games_parents p ON p.games_id = $game, games gr 
                                                            WHERE gr.id = p.games_parent_id 
                                                            AND ar.games_id = p.games_parent_id
                                                            AND g.games_types_id = 5)) as total 
                                        FROM $this->table a, games g 
                                        WHERE ((g.id = a.games_id AND a.games_id = $game)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))");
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
