<?php

namespace App;

use App\Init\Init;

class GamesSummons extends Init{

    private $table = 'games_summons';

    public function getList($game)
    {
        $summons   = $this->Db()->query("SELECT c.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as  img_list_url, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as  img_mini_url
                                            FROM $this->table c 
                                            LEFT JOIN files as icon_f ON c.img_list = icon_f.id
                                            LEFT JOIN files as icon_f2 ON c.img_mini = icon_f2.id, games g 
                                            WHERE (c.games_id = $game AND g.id = c.games_id)
                                            OR (c.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)
                                            ORDER BY `order` ASC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getProfile($id)
    {
        $summons   = $this->Db()->query("SELECT c.*, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as img_profile_url
                                            FROM $this->table c 
                                            LEFT JOIN files as icon_f ON c.img_profile = icon_f.id
                                            WHERE c.id = $id");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSpecialSkills($id)
    {
        $summons   = $this->Db()->query("SELECT s.*
                                            FROM games_summons_special_skills s
                                            WHERE s.games_summons_id = $id
                                            ORDER BY s.id ASC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getWeapons($id)
    {
        $summons   = $this->Db()->query("SELECT w.*, ca.title as weapon_name, games_elements.title as element, ca.title_eng as weapon_name_eng, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_icon, CONCAT('" . $this->getSite('url_api') . "', img_f.folder, img_f.title) as url_image
                                            FROM games_weapons w 
                                            LEFT JOIN files as img_f  ON w.img  = img_f.id
                                            LEFT JOIN files as icon_f ON w.icon = icon_f.id
                                            LEFT JOIN games_elements  ON w.games_elements_id = games_elements.id, 
                                            games_weapons_categories ca,
                                            games_summons_weapons s
                                            WHERE s.games_summons_id = $id
                                            AND s.games_weapons_id = w.id
                                            AND ca.id = w.games_weapons_categories_id");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItems($id)
    {
        $summons   = $this->Db()->query("SELECT w.*
                                            FROM games_itens w, games_summons_itens s
                                            WHERE s.games_summons_id = $id
                                            AND s.games_itens_id = w.id");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getArmors($id)
    {
        $summons   = $this->Db()->query("SELECT w.*
                                            FROM games_armors w, games_summons_armors s
                                            WHERE s.games_summons_id = $id
                                            AND s.games_armors_id = w.id");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getStatusLevel($id)
    {
        $summons   = $this->Db()->query("SELECT s.*
                                            FROM games_summons_level s
                                            WHERE s.games_summons_id = $id 
                                            ORDER BY level ASC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSkills($id)
    {
        $skills   = $this->Db()->query("SELECT s.*, IF((SELECT id FROM games_summons_skills_starters ss WHERE ss.games_skills_id = s.id AND ss.games_summons_id = $id), '<b>Completo!</b>', ap) as ap
                                            FROM games_skills s, games_summons_skills sk
                                            WHERE sk.games_summons_id = $id
                                            AND sk.games_skills_id = s.id
                                            ORDER BY s.id ASC");
        $retorno  = $skills->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCharactersCompatibility($id)
    {
        $summons   = $this->Db()->query("SELECT sc.*, c.name, c.id, c.id, c.img_mini, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as img_mini_url
                                            FROM games_summons_compatibility sc,
                                                 games_characters c
                                            LEFT JOIN files as icon_f ON c.img_mini = icon_f.id
                                            WHERE sc.games_summons_id = $id
                                            AND sc.games_characters_id = c.id
                                            ORDER BY compatibility DESC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMiniatura($game)
    {
        $summons   = $this->Db()->query("SELECT c.name, c.id, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as  img_mini_url
                                            FROM $this->table c 
                                            LEFT JOIN files as icon_f2 ON c.img_mini = icon_f2.id, games g 
                                            WHERE (c.games_id = $game AND g.id = c.games_id)
                                            OR (c.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)
                                            ORDER BY `order` ASC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getPower($game)
    {
        $summons   = $this->Db()->query("SELECT c.name, c.id, c.power, c.boost, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as  img_mini_url, (
            SELECT MAX(power) FROM $this->table aux, games aux_g  WHERE (aux.games_id = $game AND aux_g.id = aux.games_id)
            OR (aux.games_id = aux_g.games_parent_id AND aux_g.games_types_id = 5 AND aux_g.id = $game)
            ) as max
                                            FROM $this->table c 
                                            LEFT JOIN files as icon_f2 ON c.img_mini = icon_f2.id, games g 
                                            WHERE (c.games_id = $game AND g.id = c.games_id)
                                            OR (c.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)
                                            AND c.power > 0
                                            ORDER BY c.power DESC");
        $retorno       = $summons->fetchAll(\PDO::FETCH_ASSOC);
        // print_r($retorno);
        return $retorno;
    }

    public function getSummonCompatibilityByChar($char){
        $summons   = $this->Db()->query("SELECT c.compatibility, s.name, s.img_mini, s.id, CONCAT ('" . $this->getSite('url_api') . "', f.folder, f.title) as img_mini_full_url 
                                           FROM $this->table s, games_summons_compatibility c, files f 
                                          WHERE f.id = s.img_mini AND s.id = c.games_summons_id 
                                            AND c.games_characters_id = $char 
                                       ORDER BY `compatibility` DESC");
        $retorno   = $summons->fetchAll(\PDO::FETCH_ASSOC);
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
