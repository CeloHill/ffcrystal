<?php

namespace App;

use App\Init\Init;

class GamesWeapons extends Init{

    private $table = 'games_weapons';

    public function getProfile($id){
        $sql     = "SELECT w.*, ca.title as weapon_name, games_elements.title as element, games_licenses.title as license, ca.title_eng as weapon_name_eng, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image,
                    x_zone, ko, petrify, stone, stop, doom, confuse, sleep, reverse, slow, disable, immobilize, silence, blind, poison, oil, sap, hp_critical, lure, reflect, protect, shell, haste, bravery, faith, invisible, regen, `float`, berserk, buble, libra, disease, vanish, bubble
                    FROM games_weapons w 
                    LEFT JOIN files as img_f  ON w.img  = img_f.id
                    LEFT JOIN files as icon_f ON w.icon = icon_f.id
                    LEFT JOIN games_elements  ON w.games_elements_id = games_elements.id
                    LEFT JOIN games_weapons_status  ON w.id = games_weapons_status.games_weapons_id
                    LEFT JOIN games_licenses  ON w.games_licenses_id = games_licenses.id, 
                    games_weapons_categories ca 
                    WHERE w.id = $id
                    AND ca.id = w.games_weapons_categories_id";

        $armas   = $this->Db()->query($sql);
        $retorno = $armas->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getCharacters($id){
        $sql     = "SELECT c.*, CONCAT('" . $this->getSite('url_api') . "', img.folder, img.title) as img_mini_url
                    FROM games_characters c 
                    LEFT JOIN files as img  ON c.img_mini  = img.id,
                    games_weapons_characters w
                    WHERE w.games_weapons_id = $id
                    AND c.id = w.games_characters_id";

        $armas   = $this->Db()->query($sql);
        $retorno = $armas->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getList($game, $category = null, $query = null, $id = null, $pageSize = QTDPORPAGINA, $filter = null)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        $_WHERE = '';
        if(!empty($query)){
            $_WHERE = " AND (w.title LIKE '%" . $query . "%' 
                         OR w.description LIKE '%" . $query . "%' 
                         OR w.description_eng LIKE '%" . $query . "%' 
                         OR w.purchase_note LIKE '%" . $query . "%'
                         OR w.acquire LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR w.price = " . $query . "
                            OR w.attack = " . $query . "
                            OR w.attack_percent = " . $query;
            }
            $_WHERE .= ")";
        }
        if(!empty($id)){
            $_WHERE = " AND w.id = $id";
        }
        if(!empty($filter)){
            $_WHERE .= $filter;
        }
        if(empty($category)){
            $sql     = "SELECT w.*, ca.title as weapon_name, games_elements.title as element, games_licenses.title as license, ca.title_eng as weapon_name_eng, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image,
                        x_zone, ko, petrify, stone, stop, doom, confuse, sleep, reverse, slow, disable, immobilize, silence, blind, poison, oil, sap, hp_critical, lure, reflect, protect, shell, haste, bravery, faith, invisible, regen, `float`, berserk, buble, libra, disease, vanish, bubble
                        FROM games_weapons w 
                        LEFT JOIN files as img_f  ON w.img  = img_f.id
                        LEFT JOIN files as icon_f ON w.icon = icon_f.id
                        LEFT JOIN games_elements  ON w.games_elements_id = games_elements.id
                        LEFT JOIN games_licenses  ON w.games_licenses_id = games_licenses.id
                        LEFT JOIN games_weapons_status  ON w.id = games_weapons_status.games_weapons_id,
                        -- LEFT JOIN games_weapons_characters ON w.id = games_weapons_characters.games_weapons_id,
                        games_weapons_categories ca, games g 
                        WHERE ((w.games_id = $game AND g.id = w.games_id AND ca.id = w.games_weapons_categories_id )
                        OR (w.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND ca.id = w.games_weapons_categories_id ))
                        $_WHERE
                        " . $this->getOrder('ORDER BY w.games_weapons_categories_id ASC, w.order ASC', 'w') . "
                        LIMIT  $inicio, $pageSize";
                        // echo $sql; die();
            $armas   = $this->Db()->query($sql);

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table w, games g 
                                            WHERE ((w.games_id = $game AND g.id = w.games_id)
                                            OR (w.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) $_WHERE");
        }else{
            $armas   = $this->Db()->query("SELECT w.*, ca.title as weapon_name, games_elements.title as element, games_licenses.title as license, ca.title_eng as weapon_name_eng, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image,
                                            x_zone, ko, petrify, stone, stop, doom, confuse, sleep, reverse, slow, disable, immobilize, silence, blind, poison, oil, sap, hp_critical, lure, reflect, protect, shell, haste, bravery, faith, invisible, regen, `float`, berserk, buble, libra, disease, vanish, bubble 
                                            FROM games_weapons w 
                                            LEFT JOIN files as img_f  ON w.img  = img_f.id
                                            LEFT JOIN files as icon_f ON w.icon = icon_f.id
                                            LEFT JOIN games_elements  ON w.games_elements_id = games_elements.id 
                                            LEFT JOIN games_licenses  ON w.games_licenses_id = games_licenses.id
                                            LEFT JOIN games_weapons_status  ON w.id = games_weapons_status.games_weapons_id,
                                            -- LEFT JOIN games_weapons_characters ON w.id = games_weapons_characters.games_weapons_id,
                                            games_weapons_categories ca, games g 
                                            WHERE ((w.games_id = $game AND g.id = w.games_id AND ca.id = w.games_weapons_categories_id AND w.games_weapons_categories_id = " . (is_numeric($category) ? $category : 0) . ")
                                            OR (w.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND ca.id = w.games_weapons_categories_id AND w.games_weapons_categories_id = " . (is_numeric($category) ? $category : 0) . "))
                                            $_WHERE
                                            " . $this->getOrder('ORDER BY w.games_weapons_categories_id ASC, w.order ASC', 'w') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table w, games g 
                                            WHERE ((w.games_id = $game AND g.id = w.games_id AND games_weapons_categories_id = " . (is_numeric($category) ? $category : 0) . ")
                                            OR (w.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND games_weapons_categories_id = " . (is_numeric($category) ? $category : 0) . "))
                                            $_WHERE");
        }
        $retorno['list']  = $armas->fetchAll(\PDO::FETCH_ASSOC);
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

    public function getWeaponsByCharacter($char){
        $weapons   = $this->Db()->query("SELECT w.*, ca.title as weapon_name, games_elements.title as element, games_licenses.title as license, ca.title_eng as weapon_name_eng, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image,
        x_zone, ko, petrify, stone, stop, doom, confuse, sleep, reverse, slow, disable, immobilize, silence, blind, poison, oil, sap, hp_critical, lure, reflect, protect, shell, haste, bravery, faith, invisible, regen, `float`, berserk, buble, libra, disease, vanish, bubble
                                         FROM games_weapons w 
                                         LEFT JOIN files as img_f  ON w.img  = img_f.id
                                         LEFT JOIN files as icon_f ON w.icon = icon_f.id
                                         LEFT JOIN games_elements  ON w.games_elements_id = games_elements.id
                                         LEFT JOIN games_weapons_status  ON w.id = games_weapons_status.games_weapons_id
                                         LEFT JOIN games_licenses  ON w.games_licenses_id = games_licenses.id, 
                                         games_weapons_characters c, games_weapons_categories ca 
                                         WHERE c.games_weapons_id = w.id AND c.games_characters_id = " . $char . " AND ca.id = w.games_weapons_categories_id " . $this->getOrder('ORDER BY `order` ASC', 'w'));
        $retorno       = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getBuyLocationsByWeapon($Weapon){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_weapons_buy b, games_locations l WHERE b.games_locations_id =  l.id AND b.games_weapons_id = " . $Weapon);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getFindLocationsByWeapon($Weapon){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_weapons_find f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_weapons_id = " . $Weapon);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItensByWeapon($Weapon){
        $itens   = $this->Db()->query("SELECT i.title, i.id FROM games_weapons_itens wi, games_itens i WHERE wi.games_itens_id =  i.id AND wi.games_weapons_id = " . $Weapon);
        $retorno     = $itens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCategories($game){
        $weapons   = $this->Db()->query("SELECT c.id, c.title, c.title_eng, COUNT(a.id) as total
                                        FROM games_weapons_categories c
                                        LEFT JOIN games_weapons as a ON a.games_weapons_categories_id = c.id, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                        GROUP BY c.title
                                        ORDER BY `title` ASC");
        $retorno       = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    
    public function getMorphEnemyListByWeapon($weapon){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_weapons_morph a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_weapons_id = " . $weapon . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStealEnemyListByWeapon($weapon){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_weapons_steal a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_weapons_id = " . $weapon . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDropEnemyListByWeapon($weapon){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_weapons_drop a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_weapons_id = " . $weapon . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }


    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(a.id) as total 
                                        FROM $this->table a, games g 
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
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
