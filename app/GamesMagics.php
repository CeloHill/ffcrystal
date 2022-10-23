<?php

namespace App;

use App\Init\Init;

class GamesMagics extends Init{

    private $table = 'games_magics';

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

    public function getMagicsByGame($game, $category = null, $query = null, $pageSize = QTDPORPAGINA, $filter = null){
        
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
                         OR a.elemental_attack LIKE '%" . $query . "%'
                         OR a.elemental_defense LIKE '%" . $query . "%'
                         OR a.status_attack LIKE '%" . $query . "%'
                         OR a.status_defense LIKE '%" . $query . "%'
                         OR a.status_effect LIKE '%" . $query . "%'
                         OR a.note LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR a.price = " . $query . "
                            OR a.price_sell = " . $query . "
                            OR a.hp = " . $query . "
                            OR a.str = " . $query . "
                            OR a.vit = " . $query . "
                            OR a.mag = " . $query . "
                            OR a.spr = " . $query . "
                            OR a.spd = " . $query . "
                            OR a.hit = " . $query . "
                            OR a.luck = " . $query . "
                            OR a.mp = " . $query . "
                            OR a.ap_max = " . $query . "
                            OR a.ap_cost = " . $query . "
                            OR a.mp_cost = " . $query . "
                            OR a.eva = " . $query;
            }
            $_WHERE .= ")";
        }
        $_WHERE_FILTER = '';
        if(!empty($filter)){
            $_WHERE_FILTER .= $filter;
        }

        if(empty($category)){
            $sql = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, c.title as category, CONCAT('equipamentos/', LOWER(c.title)) as link
                    FROM $this->table a
                    LEFT JOIN games_magics_categories as c ON a.games_magics_categories_id = c.id
                    LEFT JOIN files as icon_f ON a.image = icon_f.id
                    LEFT JOIN files as icon_f2 ON c.icon = icon_f2.id, games g
                    WHERE ((a.games_id = $game AND g.id = a.games_id $_WHERE_FILTER)
                    OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game $_WHERE_FILTER))
                    $_WHERE 
                    " . $this->getOrder('ORDER BY a.title ASC', 'a') . "
                    LIMIT  $inicio, $pageSize";
            $magics   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) $_WHERE");
        }elseif(is_array($category) && $category[0] == 'id'){
            $sql = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, c.title as category, CONCAT('equipamentos/', LOWER(c.title)) as link
                    FROM $this->table a
                    LEFT JOIN games_magics_categories as c ON a.games_magics_categories_id = c.id
                    LEFT JOIN files as icon_f ON a.image = icon_f.id
                    LEFT JOIN files as icon_f2 ON c.icon = icon_f2.id, games g
                    WHERE ((a.games_id = $game AND g.id = a.games_id)
                    OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                    AND a.id = " . (!is_numeric($category) ? $category[1] : 0) . "
                    $_WHERE ";
            // echo (!is_numeric($category) ? $category[1] : 0); die();
            $magics   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) AND a.id = " . (!is_numeric($category) ? $category[1] : 0) . " $_WHERE");
        }else{
            $magics   = $this->Db()->query("SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, c.title as category, CONCAT('equipamentos/', LOWER(c.title)) as link
                                            FROM $this->table a 
                                            LEFT JOIN games_magics_categories as c ON a.games_magics_categories_id = c.id
                                            LEFT JOIN files as icon_f ON a.image = icon_f.id
                                            LEFT JOIN files as icon_f2 ON c.icon = icon_f2.id, games g
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            AND a.games_magics_categories_id = " . (is_numeric($category) ? $category : 0) . "
                                            $_WHERE
                                            " . $this->getOrder('ORDER BY a.title ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            AND games_magics_categories_id = " . (is_numeric($category) ? $category : 0) . " $_WHERE");
        }
        $retorno['list']  = $magics->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['count'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0];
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

    public function getCategories($game){
        $magics   = $this->Db()->query("SELECT c.id, c.title, COUNT(a.id) as total, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as icon
                                        FROM games_magics_categories c
                                        LEFT JOIN games_magics as a ON a.games_magics_categories_id = c.id
                                        LEFT JOIN files as icon_f ON c.icon = icon_f.id, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                        GROUP BY c.title
                                        ORDER BY `title` ASC 
                                        LIMIT 0 , 30");
        $retorno       = $magics->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    
    public function getMagicSkillsByMagic($magic){
        $sql     = "SELECT s.id, s.name, s.ap, s.ap_icon, s.mp, s.effect, s.quantity, s.order, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as ap_icon
                    FROM games_magics_skills s
                    LEFT JOIN files as icon_f ON s.ap_icon = icon_f.id
                    WHERE s.games_magics_id = " . $magic . " 
                    ORDER BY s.order ASC";
        $skills  = $this->Db()->query($sql);
        $retorno = $skills->fetchAll(\PDO::FETCH_ASSOC);

        return $retorno;
    }

    public function getCompatibilityByMagic($magic){
        $locations   = $this->Db()->query("SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_magics_characters a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_magics_id = " . $magic . " ORDER BY l.order ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getBuyLocationsByMagic($magic){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_magics_buy b, games_locations l WHERE b.games_locations_id =  l.id AND b.games_magics_id = " . $magic);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getFindLocationsByMagic($magic){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_magics_find f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_magics_id = " . $magic);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMagicsByWeapon($weapon){
        $sql      = "SELECT m.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, c.title as category 
                     FROM games_weapons_magics w, games_magics m, games_magics_categories c
                     LEFT JOIN files as icon_f ON c.icon = icon_f.id
                     WHERE m.id = w.games_magics_id 
                     AND m.games_magics_categories_id = c.id
                     AND w.games_weapons_id = " . $weapon;
        $magics   = $this->Db()->query($sql);
        $retorno  = $magics->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSkillsByWeapon($weapon){
        $sql      = "SELECT m.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon
                     FROM games_weapons_skills w, games_skills m
                     LEFT JOIN files as icon_f ON m.image = icon_f.id
                     WHERE m.id = w.games_skills_id 
                     AND w.games_weapons_id = " . $weapon;
        $magics   = $this->Db()->query($sql);
        $retorno  = $magics->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMagicsByArmor($armor){
        $sql      = "SELECT m.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_icon, c.title as category  
                     FROM games_armors_magics w,games_magics m, games_magics_categories c
                     LEFT JOIN files as f ON c.icon = f.id 
                     WHERE m.id = w.games_magics_id 
                     AND m.games_magics_categories_id = c.id
                     AND w.games_armors_id = " . $armor;

        $magics   = $this->Db()->query($sql);
        $retorno  = $magics->fetchAll(\PDO::FETCH_ASSOC);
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
