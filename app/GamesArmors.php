<?php

namespace App;

use App\Init\Init;

class GamesArmors extends Init{

    private $table = 'games_armors';

    public function getProfile($id){
        $armors   = $this->Db()->query("SELECT a.*, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, c.title as category
                                        FROM $this->table a 
                                        LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                        LEFT JOIN games_armors_categories as c ON a.games_armors_categories_id = c.id,
                                        games_configs conf
                                        LEFT JOIN files as icon_f2 ON conf.icon_armors = icon_f2.id
                                        WHERE a.id = $id");

        $retorno = $armors->fetchAll(\PDO::FETCH_ASSOC);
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

    public function getArmorsByGame($game, $category = null, $query = null, $id = null, $pageSize = QTDPORPAGINA, $filter = null){
        
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        $_WHERE = '';
        if(!empty($id)){
            $_WHERE = " AND a.id = $id";
        }
        if(!empty($filter)){
            $_WHERE .= $filter;
        }
        if(!empty($query)){
            $_WHERE = " AND (a.name LIKE '%" . $query . "%' 
                         OR a.description LIKE '%" . $query . "%' 
                         OR a.description_eng LIKE '%" . $query . "%' 
                         OR a.purchase_note LIKE '%" . $query . "%'
                         OR a.growth LIKE '%" . $query . "%'
                         OR a.acquire LIKE '%" . $query . "%'
                         OR a.elemental_boost LIKE '%" . $query . "%'
                         OR a.elemental_halved LIKE '%" . $query . "%'
                         OR a.elemental_nullify LIKE '%" . $query . "%'
                         OR a.elemental_absorved LIKE '%" . $query . "%'
                         OR a.effect LIKE '%" . $query . "%'
                         OR a.effect_eng LIKE '%" . $query . "%'
                         OR a.growth LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR a.price = " . $query . "
                            OR a.evade = " . $query . "
                            OR a.magic_evade = " . $query . "
                            OR a.defense = " . $query . "
                            OR a.defense_percent = " . $query . "
                            OR a.strength = " . $query . "
                            OR a.speed = " . $query . "
                            OR a.spirit = " . $query . "
                            OR a.magic = " . $query;
            }
            $_WHERE .= ")";
        }

    //  echo $_WHERE;

        if(empty($category)){
            $armors   = $this->Db()->query("SELECT a.*, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, games_licenses.title as license, c.title as category, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image
                                            FROM $this->table a 
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                            LEFT JOIN files as img_f  ON a.image  = img_f.id
                                            LEFT JOIN games_licenses  ON a.games_licenses_id = games_licenses.id
                                            LEFT JOIN games_armors_categories as c ON a.games_armors_categories_id = c.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_armors = icon_f2.id, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id AND a.games_id = conf.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND g.games_parent_id = conf.games_id))
                                            $_WHERE 
                                            " . $this->getOrder('ORDER BY a.name ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            $_WHERE");
        }else{
            $armors   = $this->Db()->query("SELECT a.*, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, games_licenses.title as license, c.title as category, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image
                                            FROM $this->table a 
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                            LEFT JOIN files as img_f  ON a.image  = img_f.id
                                            LEFT JOIN games_licenses  ON a.games_licenses_id = games_licenses.id
                                            LEFT JOIN games_armors_categories as c ON a.games_armors_categories_id = c.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_armors = icon_f2.id, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id AND a.games_id = conf.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND g.games_parent_id = conf.games_id))
                                            AND games_armors_categories_id = " . (is_numeric($category) ? $category : 0) . "
                                            $_WHERE
                                            " . $this->getOrder('ORDER BY a.name ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            AND games_armors_categories_id = " . (is_numeric($category) ? $category : 0) . " $_WHERE");
        }
        $retorno['list']  = $armors->fetchAll(\PDO::FETCH_ASSOC);
        // print_r($retorno['list']); die();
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

    public function getCategories($game){
        $armors   = $this->Db()->query("SELECT c.id, c.title, c.title_eng, c.icon, COUNT(a.id) as total
                                        FROM games_armors_categories c
                                        LEFT JOIN games_armors as a ON a.games_armors_categories_id = c.id, games g 
                                        WHERE (a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)
                                        GROUP BY c.title
                                        ORDER BY `title` ASC 
                                        LIMIT 0 , 30");
        $retorno       = $armors->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getBuyLocationsByArmor($armor){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_armors_buy b, games_locations l WHERE b.games_locations_id =  l.id AND b.games_armors_id = " . $armor);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getFindLocationsByArmor($armor){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_armors_find f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_armors_id = " . $armor);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCompatibilityByArmor($armor){
        // echo "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_armors_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_armors_id = " . $armor;
        $locations   = $this->Db()->query("SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_armors_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_armors_id = " . $armor . " ORDER BY l.order ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    
    public function getSkillsByArmor($armor){
        $sql      = "SELECT m.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon
                     FROM games_armors_skills w, games_skills m
                     LEFT JOIN files as icon_f ON m.image = icon_f.id
                     WHERE m.id = w.games_skills_id 
                     AND w.games_armors_id = " . $armor;
        $magics   = $this->Db()->query($sql);
        $retorno  = $magics->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStartersByArmor($armor){
        // echo "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_armors_compatibility a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_armors_id = " . $armor;
        $locations   = $this->Db()->query("SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar FROM games_armors_starters a, games_characters l, files f WHERE a.games_characters_id =  l.id AND l.img_mini = f.id AND a.games_armors_id = " . $armor . " ORDER BY l.order ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMorphEnemyListByArmor($armor){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_armors_morph a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_armors_id = " . $armor . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStealEnemyListByArmor($armor){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_armors_steal a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_armors_id = " . $armor . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDropEnemyListByArmor($armor){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_armors_drop a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_armors_id = " . $armor . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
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
