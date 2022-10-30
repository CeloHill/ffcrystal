<?php

namespace App;

use App\Init\Init;

class GamesSkills extends Init{

    private $table = 'games_skills';

    public function getList($page = 1, $pageSize = QTDPORPAGINA, $filter = [])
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

    public function getCharactersSkillsByGame($game, $character = '', $type = ''){
        if(!empty($type)){
            // echo "SELECT s.* FROM $this->table s, games_skills_characters c WHERE s.id = c.games_skills_id AND c.games_characters_id = $character AND s.games_id = $game AND games_skills_types_id IN " . $type . " ORDER BY `id` ASC"; die();
            $skills   = $this->Db()->query("SELECT s.*, CONCAT('" . $this->getSite('url_api') . "', img.folder, img.title) as img_principal 
                                            FROM $this->table s
                                            LEFT JOIN files as img ON s.image = img.id, games_skills_characters c
                                            WHERE s.id = c.games_skills_id 
                                            AND c.games_characters_id = $character 
                                            AND s.games_id = $game 
                                            AND games_skills_types_id IN " . $type . " ORDER BY `id` ASC");
        }else{
            $skills   = $this->Db()->query("SELECT s.*, CONCAT('" . $this->getSite('url_api') . "', img.folder, img.title) as img_principal
                                                FROM $this->table s
                                                LEFT JOIN files as img ON s.image = img.id, games_skills_characters c 
                                                WHERE s.id = c.games_skills_id 
                                                AND c.games_characters_id = $character 
                                                AND s.games_id = $game 
                                                ORDER BY `id` ASC");
        }
        $retorno  = $skills->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCategories($game)
    {
        $skills   = $this->Db()->query("SELECT s.id, s.name, s.description, COUNT(a.id) as total
                                        FROM games_skills_types s
                                        LEFT JOIN games_skills as a ON a.games_skills_types_id = s.id, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                        AND a.games_skills_types_id != 8
                                        GROUP BY s.name
                                        ORDER BY `name` ASC 
                                        LIMIT 0 , 30");
        $retorno       = $skills->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game)
    {
        $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }

    public function getCompatibilityBySkill($skill)
    {
        $sql         = "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar 
                        FROM games_skills_characters a, games_characters l, files f 
                        WHERE a.games_characters_id =  l.id 
                        AND l.img_mini = f.id 
                        AND a.games_skills_id = " . $skill . " 
                        ORDER BY l.order ASC";
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSummonsStartersBySkill($skill)
    {
        $sql         = "SELECT l.name, l.id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as url_avatar 
                        FROM games_summons_skills_starters s, games_summons l, files f 
                        WHERE s.games_summons_id =  l.id 
                        AND l.img_mini = f.id 
                        AND s.games_skills_id = " . $skill . " 
                        ORDER BY l.order ASC";
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItensBySkill($skill)
    {
        $itens   = $this->Db()->query("SELECT i.title, i.id FROM games_skills_itens wi, games_itens i WHERE wi.games_itens_id =  i.id AND wi.games_skills_id = " . $skill);
        $retorno     = $itens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSkillsByGame($game, $category = null, $query = null, $pageSize = QTDPORPAGINA, $job = 0, $filter = null)
    {    
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        if(defined('CATEGORIA')){
            $category = CATEGORIA;
        }
        $_WHERE = '';

        if(!empty($query)){
            $_WHERE .= " AND (a.title LIKE '%" . $query . "%' 
                         OR a.subtitle LIKE '%" . $query . "%' 
                         OR a.description LIKE '%" . $query . "%'
                         OR a.acquire LIKE '%" . $query . "%'";
            if(is_numeric($query)){
                $_WHERE .= " OR a.games_skills_types_id = " . $query;
            }
            $_WHERE .= ")";
        }

        $_WHERE_FILTER = '';
        if(!empty($filter)){
            $_WHERE_FILTER .= $filter;
        }

        if(empty($category)){
            $_WHERE .= ' AND a.games_skills_types_id != 8 ';
            $sql      = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as mImage, c.name as category, c.id as category_id
                        FROM $this->table a 
                        LEFT JOIN files as icon_f ON a.image = icon_f.id
                        LEFT JOIN games_skills_types as c ON a.games_skills_types_id = c.id, games g 
                        WHERE ((a.games_id = $game AND g.id = a.games_id $_WHERE_FILTER)
                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game $_WHERE_FILTER))
                        $_WHERE 
                        " . $this->getOrder('ORDER BY a.order ASC, a.title ASC', 'a') . "
                        LIMIT  $inicio, $pageSize";
            $skills   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) $_WHERE");
        }elseif(is_array($category) && $category[0] == 'id'){
            $_WHERE .= ' AND a.games_skills_types_id != 8 ';
            $sql      = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as mImage, c.name as category, c.id as category_id
                        FROM $this->table a 
                        LEFT JOIN files as icon_f ON a.image = icon_f.id
                        LEFT JOIN games_skills_types as c ON a.games_skills_types_id = c.id, games g 
                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                        AND a.id = " . (is_numeric($category[1]) ? $category[1] : 0) . "
                        $_WHERE 
                        " . $this->getOrder('ORDER BY a.order ASC, a.title ASC', 'a') . "
                        LIMIT  $inicio, $pageSize";
            $skills   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            AND a.id = " . (is_numeric($category[1]) ? $category[1] : 0) . " $_WHERE");
        }elseif($job > 0){
            $sql      = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as mImage, c.name as category, c.id as category_id
                        FROM $this->table a
                        LEFT JOIN files as icon_f ON a.image = icon_f.id
                        LEFT JOIN games_skills_types as c ON a.games_skills_types_id = c.id,
                        games_system_jobs_skills_list j, games g 
                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                        AND j.games_system_jobs_id = $job
                        AND a.games_skills_types_id " . (is_numeric($category) ? " = $category " : " $category ") . "
                        AND a.id = j.games_skills_id
                        $_WHERE 
                        " . $this->getOrder('ORDER BY a.order ASC, a.title ASC', 'a') . "
                        LIMIT  $inicio, $pageSize";
                        // echo $sql;
            $skills   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) AND a.id " . (is_numeric($category) ? " = $category " : " $category ") . " $_WHERE ");

        }else{
            $sql      = "SELECT a.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as mImage, c.name as category, c.id as category_id
                        FROM $this->table a 
                        LEFT JOIN files as icon_f ON a.image = icon_f.id
                        LEFT JOIN games_skills_types as c ON a.games_skills_types_id = c.id, games g 
                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                        AND a.games_skills_types_id = " . (is_numeric($category) ? $category : 0) . "
                        $_WHERE 
                        " . $this->getOrder('ORDER BY a.order ASC, a.title ASC', 'a') . "
                        LIMIT  $inicio, $pageSize";

            $skills   = $this->Db()->query($sql);
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table a, games g 
                                            WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            AND games_skills_types_id = " . (is_numeric($category) ? $category : 0) . " $_WHERE");
        }
        // echo $sql; die();
        $retorno['list']  = $skills->fetchAll(\PDO::FETCH_ASSOC);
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

    public function countByGameMenu($game){
        $count   = $this->Db()->query("SELECT COUNT(a.id) as total 
                                         FROM $this->table a, games g  
                                         WHERE ((a.games_id = $game AND g.id = a.games_id)
                                            OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                         AND games_skills_types_id != 8");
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
