<?php

namespace App;

use App\Init\Init;

class GamesCharacters extends Init{

    private $table = 'games_characters';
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

    public function getCharactersByGame($game){
        $personagens   = $this->Db()->query("SELECT c.*, g.url, g.title as game, g.id as gId, j.title as cJob, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as img_list_url
                                                FROM games_characters c
                                                LEFT JOIN files as icon_f ON c.img_list = icon_f.id
                                                LEFT JOIN games_parents p ON p.games_id = c.games_id
                                                LEFT JOIN games_system_jobs j ON j.id = c.games_system_jobs_id
                                                LEFT JOIN games as g ON g.id = c.games_id
                                                WHERE c.games_id = $game OR (p.games_parent_id = $game AND (g.games_types_id = 8 OR g.games_types_id = 5 OR g.games_types_id = 3 OR g.games_types_id = 2))
                                                AND g.id = c.games_id
                                                ORDER BY `order` ASC");                                             
        $retorno       = $personagens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCharactersById($id){
        $personagem   = $this->Db()->query("SELECT c.*, CONCAT(f.folder, f.title) as img_principal, sj.title as cJob, j.title as job, cat.title as weapon_type, chat.title as char_type, p.name as designer
                                            FROM $this->table c
                                            LEFT JOIN games_system_jobs sj ON sj.id = c.games_system_jobs_id, files f, games_characters_jobs j, games_weapons_categories cat, games_characters_categories chat, people p
                                            WHERE cat.id = c.games_weapons_categories_id 
                                            AND j.id = c.games_characters_jobs_id 
                                            AND chat.id = c.games_characters_categories_id
                                            AND p.id = c.people_id
                                            AND c.id = " . $id . " 
                                            AND f.id = c.img_profile ");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return isset($retorno[0]) ? $retorno[0] : null;
    }

    public function getPortraitsByCharacter($character){
        $personagem   = $this->Db()->query("SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as port, description
                                            FROM games_characters_portraits p, files f
                                            WHERE p.games_characters_id = $character
                                            AND p.files_id = f.id");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSpritesByCharacter($character){
        $personagem   = $this->Db()->query("SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as port, description
                                            FROM games_characters_sprites p, files f
                                            WHERE p.games_characters_id = $character
                                            AND p.files_id = f.id");
        $retorno       = $personagem->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT (COUNT(c.id)+(SELECT COUNT(cr.id) as total_to_remaster 
                                                            FROM games_characters cr
                                                            LEFT JOIN games_parents p ON p.games_id = $game, games gr 
                                                            WHERE gr.id = p.games_parent_id 
                                                            AND cr.games_id = p.games_parent_id)) as total 
                                       FROM games_characters c, games g 
                                       WHERE g.id = c.games_id 
                                       AND c.games_id = $game");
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
        $game    = $this->Db()->query("SELECT c.height, c.name, c.id, c.games_id, g.url, g.title as game, g.id as gId, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img_principal 
                                         FROM " . $this->table . " c
                                         LEFT JOIN games as g ON g.id = c.games_id
                                         LEFT JOIN games_parents p ON p.games_id = c.games_id
                                         LEFT JOIN files as f ON f.id = c.img_mini
                                         WHERE c.games_id = $game OR (p.games_parent_id = $game AND (g.games_types_id = 8 OR g.games_types_id = 5 OR g.games_types_id = 3 OR g.games_types_id = 2))
                                         ORDER BY c.order ASC " . $_set_limite);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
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
