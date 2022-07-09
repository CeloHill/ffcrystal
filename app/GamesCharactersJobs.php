<?php

namespace App;

use App\Init\Init;

class GamesCharactersJobs extends Init{

    private $table = 'games_system_jobs';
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

    public function getJobsByGame($game){
        $personagens   = $this->Db()->query("SELECT c.*, g.url, g.title as game, g.id as gId, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as img_list_url
                                                FROM games_system_jobs c
                                                LEFT JOIN files as icon_f ON c.img_list = icon_f.id, games g
                                                WHERE c.games_id = $game 
                                                AND g.id = c.games_id
                                                ORDER BY `order` ASC");                                             
        $retorno       = $personagens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getJobById($id){
        $personagem   = $this->Db()->query("SELECT j.*, CONCAT(f.folder, f.title) as img_principal, status.*
                                            FROM $this->table j
                                            LEFT JOIN games_system_jobs_status status ON status.games_system_jobs_id = j.id
                                            LEFT JOIN files f ON f.id = j.img_profile
                                            WHERE j.id = $id");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getPortraitsByJob($character){
        $personagem   = $this->Db()->query("SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as port, description
                                            FROM games_system_jobs_portraits p, files f
                                            WHERE p.games_system_jobs_id = $character
                                            AND p.files_id = f.id");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSpritesByJob($character){
        $personagem   = $this->Db()->query("SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as port, description
                                            FROM games_system_jobs_sprites p, files f
                                            WHERE p.games_system_jobs_id = $character
                                            AND p.files_id = f.id");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(j.id) as total 
                                       FROM games_system_jobs j, games g 
                                       WHERE g.id = j.games_id 
                                       AND j.games_id = $game");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }

    public function getDataByUrl($url)
    {
        $game    = $this->Db()->query("SELECT g.*, t.name as type FROM games g, games_types t WHERE t.id = g.games_types_id AND g.url LIKE '" . $url . "'");
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getMiniaturas($game, $limite = '')
    {
        $_set_limite = '';
        if($limite > 0){
            $_set_limite = ' LIMIT 0, ' . $limite;
        }
        // echo "SELECT c.title, c.id, c.games_id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img_principal 
        // FROM $this->table j
        // LEFT JOIN files as f ON f.id = j.img_mini
        // WHERE j.games_id = $game
        // ORDER BY j.order ASC " . $_set_limite;
        $game    = $this->Db()->query("SELECT s.*, j.title, j.id, j.games_id, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img_principal 
                                         FROM games_system_jobs j
                                         LEFT JOIN games_system_jobs_status as s ON s.games_system_jobs_id = j.id 
                                         LEFT JOIN files as f ON f.id = j.img_mini
                                         WHERE j.games_id = $game
                                         ORDER BY j.order ASC " . $_set_limite);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getJobWeapons($job)
    {
        $count   = $this->Db()->query("SELECT p.title, p.title_eng
                                        FROM games_weapons_categories p, games_system_jobs_weapons a 
                                        WHERE a.games_weapons_categories_id = p.id
                                        AND a.games_system_jobs_id = $job");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getJobGears($job)
    {
        $count   = $this->Db()->query("SELECT p.title, p.title_eng
                                        FROM games_armors_categories p, games_system_jobs_armors a 
                                        WHERE a.games_armors_categories_id = p.id
                                        AND a.games_system_jobs_id = $job");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getJobSkills($job)
    {
        $count   = $this->Db()->query("SELECT p.name, p.id
                                        FROM games_skills_types p, games_system_jobs_skills a 
                                        WHERE a.games_skills_types_id = p.id
                                        AND a.games_system_jobs_id = $job
                                        ORDER BY p.order ASC");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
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
