<?php

namespace App;

use App\Init\Init;

class GamesItens extends Init{

    private $table = 'games_itens';

    public function getProfile($id){
        $principal   = $this->Db()->query("SELECT a.*, a.icon, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, c.title as category, c.id as category_id
                                            FROM $this->table a
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                            LEFT JOIN games_itens_categories as c ON a.games_itens_categories_id = c.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_itens = icon_f2.id
                                            WHERE a.id = $id");

        $retorno = $principal->fetchAll(\PDO::FETCH_ASSOC);
        return isset($retorno[0]) ? $retorno[0] : '';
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

    public function getItensByGame($game, $category = null, $query = null, $pageSize = QTDPORPAGINA, $id = null, $filter = null){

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
                         OR a.description_eng LIKE '%" . $query . "%' 
                         OR a.purchase_note LIKE '%" . $query . "%'
                         OR a.find_note LIKE '%" . $query . "%'
                         OR a.acquire LIKE '%" . $query . "%'
                         OR a.effect LIKE '%" . $query . "%'
                         OR a.objective LIKE '%" . $query . "%'
                         OR a.objective_eng LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR a.price_buy = " . $query . "
                            OR a.price_sell = " . $query . "
                            OR a.effect_level = " . $query;
            }
            $_WHERE .= ")";
        }

        $_WHERE_ID = '';
        $_WHERE_FILTER = '';
        if(!empty($id)){
            $_WHERE_ID .= " AND a.id = $id";
        }
        if(!empty($filter)){
            $_WHERE_FILTER .= $filter;
        }

        if(empty($category)){
            $principal   = $this->Db()->query("SELECT a.*, a.icon, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, c.title as category, c.id as category_id
                                            FROM $this->table a
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                            LEFT JOIN games_itens_categories as c ON a.games_itens_categories_id = c.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_itens = icon_f2.id, games g
                                            WHERE (a.games_id = $game AND g.id = a.games_id AND a.games_id = conf.games_id $_WHERE_ID $_WHERE_FILTER $_WHERE)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND  g.games_parent_id = conf.games_id $_WHERE_ID $_WHERE_FILTER $_WHERE) 
                                            " . $this->getOrder('ORDER BY a.order ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE (a.games_id = $game AND g.id = a.games_id $_WHERE_ID $_WHERE_FILTER $_WHERE)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game $_WHERE_ID $_WHERE_FILTER $_WHERE)");
        }else{
            $principal   = $this->Db()->query("SELECT a.*, IF(a.icon > 0, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title), CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title)) as url_icon, c.title as category, c.id as category_id
                                            FROM $this->table a
                                            LEFT JOIN files as icon_f ON a.icon = icon_f.id
                                            LEFT JOIN games_itens_categories as c ON a.games_itens_categories_id = c.id,
                                            games_configs conf
                                            LEFT JOIN files as icon_f2 ON conf.icon_itens = icon_f2.id, games g
                                            WHERE (a.games_id = $game AND g.id = a.games_id AND a.games_id = conf.games_id AND games_itens_categories_id = " . (is_numeric($category) ? $category : 0) . ")
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND g.games_parent_id = conf.games_id AND games_itens_categories_id = " . (is_numeric($category) ? $category : 0) . ")
                                            $_WHERE
                                            " . $this->getOrder('ORDER BY a.order ASC', 'a') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g
                                            WHERE (a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game) 
                                            AND games_itens_categories_id = " . (is_numeric($category) ? $category : 0) . " $_WHERE");
        }

        $retorno['list']   = $principal->fetchAll(\PDO::FETCH_ASSOC);
        // print_r($retorno['list']);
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
                                        FROM games_itens_categories c
                                        LEFT JOIN games_itens as a ON a.games_itens_categories_id = c.id, games g
                                        WHERE (a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game) 
                                        GROUP BY c.title
                                        ORDER BY `title` ASC 
                                        LIMIT 0 , 30");
        $retorno       = $armors->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getBuyLocationsByItem($item){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_itens_buy b, games_locations l WHERE b.games_locations_id =  l.id AND b.games_itens_id = " . $item);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getFindLocationsByItem($item){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_itens_find f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_itens_id = " . $item);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStealEnemyListByItem($item){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_itens_steal a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_itens_id = " . $item . " ORDER BY e.name ASC"; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDropEnemyListByItem($item){
        $sql         = "SELECT e.name, e.id, e.games_enemies_types_id 
                          FROM games_enemies e, games_enemies_itens_drop a 
                         WHERE a.games_enemies_id =  e.id 
                           AND a.games_itens_id = " . $item . " ORDER BY e.name ASC"; 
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
