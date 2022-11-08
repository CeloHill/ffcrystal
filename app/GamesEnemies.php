<?php

namespace App;

use App\Init\Init;

class GamesEnemies extends Init{

    private $table = 'games_enemies';

    public function getProfile($id){
        $principal = $this->Db()->query("SELECT i.id, i.games_id, i.games_enemies_types_id, i.level, i.name, i.move, i.jump, i.image, i.hp, i.mp, i.attack, i.magic_attack, i.defense, i.magic_defense, i.dexterity, i.percentual_defense, i.luck, i.attacks, i.absorbs, i.block, i.resist, i.vulnerable, i.imune, i.ap, i.gil, i.speed, i.spirit, i.strength, i.drop_card, i.observacao, case when i.level_formula IS NULL or i.level_formula = ''
                                                then i.exp
                                                else CONCAT(i.exp, ' <span data-type=\"formula\">(', i.level_formula, ')</span>')
                                                end as exp, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, 'something' as link
                                            FROM $this->table i
                                            LEFT JOIN files as icon_f ON i.image = icon_f.id
                                            WHERE i.id = $id");
                                            // print_r($principal); die();
        $retorno = $principal->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getMaxValues($game){
        $principal = $this->Db()->query("SELECT 
                                            MAX(i.level) AS 'max_level', 
                                            MAX(i.move) AS 'max_move', 
                                            MAX(i.jump) AS 'max_jump', 
                                            MAX(i.hp) AS 'max_hp', 
                                            MAX(i.mp) AS 'max_mp', 
                                            MAX(i.attack) AS 'max_attack', 
                                            MAX(i.magic_attack) AS 'max_magic_attack', 
                                            MAX(i.evasion) AS 'max_evasion', 
                                            MAX(i.mag_evasion) AS 'max_mag_evasion', 
                                            MAX(i.defense) AS 'max_defense', 
                                            MAX(i.magic_defense) AS 'max_magic_defense', 
                                            MAX(i.dexterity) AS 'max_dexterity', 
                                            MAX(i.percentual_defense) AS 'max_percentual_defense', 
                                            MAX(i.luck) AS 'max_luck', 
                                            MAX(i.ap) AS 'max_ap', 
                                            MAX(i.gil) AS 'max_gil', 
                                            MAX(i.exp) AS 'max_exp', 
                                            MAX(i.speed) AS 'max_speed', 
                                            MAX(i.spirit) AS 'max_spirit', 
                                            MAX(i.strength) AS 'max_strength', 
                                            MAX(l.level) AS 'max_el_level', 
                                            MAX(l.hp) AS 'max_el_hp', 
                                            MAX(l.mp) AS 'max_el_mp', 
                                            MAX(l.str) AS 'max_el_str', 
                                            MAX(l.vit) AS 'max_el_vit', 
                                            MAX(l.mag) AS 'max_el_mag', 
                                            MAX(l.spr) AS 'max_el_spr', 
                                            MAX(l.spd) AS 'max_el_spd', 
                                            MAX(l.eva) AS 'max_el_eva', 
                                            MAX(l.exp) AS 'max_el_exp'
                                            FROM $this->table i 
                                            LEFT JOIN games_enemies_level as l ON i.id = l.games_enemies_id
                                            WHERE i.games_id = $game");
        $retorno = $principal->fetchAll(\PDO::FETCH_ASSOC);
        // print_r($retorno);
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

    public function getEnemiesCategories($enemy){
        $locations   = $this->Db()->query("SELECT c.name, c.id FROM games_enemies_categories c, games_enemies_categories_list l WHERE l.games_enemies_categories_id = c.id AND l.games_enemies_id = " . $enemy);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getEnemiesByGame($game, $category = null, $class = null, $where = null, $whereTable = null, $query = null, $pageSize = QTDPORPAGINA, $id = null){

        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        $_WHERE = '';
        $_WHERE_TABLE = '';
        if(!empty($query)){
            $_WHERE = " AND i.name LIKE '%" . $query . "%'";
        }

        if($id > 0){
            $_WHERE = " AND i.id = $id";
        }

        if(!empty($class)){
            $_WHERE_TABLE = ', games_enemies_categories_list cl';
            $_WHERE = " AND cl.games_enemies_id = i.id AND cl.games_enemies_categories_id = $class";
        }

        if(!empty($where)){
            $_WHERE = $where;
        }

        if(!empty($whereTable)){
            $_WHERE_TABLE .= $whereTable;
        }

        if(empty($category)){
            //     echo "SELECT i.id, i.games_id, i.games_enemies_types_id, i.level, i.bribe, i.monsterArena, i.overkillHp, i.overkillAp, i.scan_en, i.scan_pt, i.sensor_en, i.sensor_pt, i.evasion, i.mag_evasion, i.name, i.move, i.jump, i.image, i.hp, i.mp, i.attack, i.magic_attack, i.defense, i.magic_defense, i.dexterity, i.percentual_defense, i.luck, i.attacks, i.absorbs, i.block, i.resist, i.vulnerable, i.imune, i.ap, i.gil, i.speed, i.spirit, i.strength, i.drop_card, i.observacao, games_magics_id, games_skills_id, skills.title as skill, magics.title as magic, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, case when i.level_formula IS NULL or i.level_formula = ''
            //     then i.exp
            //     else CONCAT(i.exp, ' <span data-type=\"formula\">(', i.level_formula, ')</span>')
            //     end as exp, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, 'something' as link, status.*
            // FROM $this->table i
            // LEFT JOIN files as icon_f ON i.image = icon_f.id
            // LEFT JOIN games_magics as magics ON i.games_magics_id = magics.id
            // LEFT JOIN games_skills as skills ON i.games_skills_id = skills.id
            // LEFT JOIN files as icon_f2 ON i.icon = icon_f2.id
            // LEFT JOIN games_enemies_status_properties as status ON status.games_enemies_id = i.id$_WHERE_TABLE, games g
            // WHERE ((i.games_id = $game AND g.id = i.games_id)
            // OR (i.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
            // $_WHERE 
            // " . $this->getOrder('ORDER BY i.name ASC', 'i') . "
            // LIMIT  $inicio, $pageSize";
            $principal   = $this->Db()->query("SELECT status.*, i.id, i.games_id, i.games_enemies_types_id, i.level, i.bribe, i.monsterArena, i.overkillHp, i.overkillAp, i.scan_en, i.scan_pt, i.sensor_en, i.sensor_pt, i.evasion, i.mag_evasion, i.name, i.move, i.jump, i.image, i.hp, i.mp, i.attack, i.magic_attack, i.defense, i.magic_defense, i.dexterity, i.percentual_defense, i.luck, i.attacks, i.absorbs, i.block, i.resist, i.vulnerable, i.imune, i.ap, i.gil, i.speed, i.spirit, i.strength, i.drop_card, i.observacao, games_magics_id, games_skills_id, skills.title as skill, magics.title as magic, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, case when i.level_formula IS NULL or i.level_formula = ''
                                                then i.exp
                                                else CONCAT(i.exp, ' <span data-type=\"formula\">(', i.level_formula, ')</span>')
                                                end as exp, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, 'something' as link
                                            FROM $this->table i
                                            LEFT JOIN files as icon_f ON i.image = icon_f.id
                                            LEFT JOIN games_magics as magics ON i.games_magics_id = magics.id
                                            LEFT JOIN games_skills as skills ON i.games_skills_id = skills.id
                                            LEFT JOIN files as icon_f2 ON i.icon = icon_f2.id
                                            LEFT JOIN games_enemies_status_properties as status ON status.games_enemies_id = i.id$_WHERE_TABLE, games g
                                            WHERE ((i.games_id = $game AND g.id = i.games_id)
                                            OR (i.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                                            $_WHERE 
                                            " . $this->getOrder('ORDER BY i.name ASC', 'i') . "
                                            LIMIT  $inicio, $pageSize");
                                            // echo print_r($principal); die();
            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table i$_WHERE_TABLE 
                                            WHERE i.games_id = $game $_WHERE");
        }elseif(is_array($category) && $category[0] == 'location'){
            $principal   = $this->Db()->query("SELECT status.*, i.id, i.games_id, i.icon, i.games_enemies_types_id, i.level, i.bribe, i.monsterArena, i.overkillHp, i.overkillAp, i.scan_en, i.scan_pt, i.sensor_en, i.sensor_pt, i.evasion, i.mag_evasion, i.name, i.move, i.jump, i.image, i.hp, i.mp, i.attack, i.magic_attack, i.defense, i.magic_defense, i.dexterity, i.percentual_defense, i.luck, i.attacks, i.absorbs, i.block, i.resist, i.vulnerable, i.imune, i.ap, i.gil, i.speed, i.spirit, i.strength, i.drop_card, i.observacao, i.games_magics_id, i.games_skills_id, skills.title as skill, magics.title as magic, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, case when i.level_formula IS NULL or i.level_formula = ''
                                                then i.exp
                                                else CONCAT(i.exp, ' <span data-type=\"formula\">(', i.level_formula, ')</span>')
                                                end as exp, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, 'something' as link
                                            FROM $this->table i
                                            LEFT JOIN files as icon_f ON i.image = icon_f.id
                                            LEFT JOIN games_magics as magics ON i.games_magics_id = magics.id
                                            LEFT JOIN games_skills as skills ON i.games_skills_id = skills.id
                                            LEFT JOIN files as icon_f2 ON i.icon = icon_f2.id
                                            LEFT JOIN games_enemies_status_properties as status ON status.games_enemies_id = i.id,
                                            games_enemies_locations l$_WHERE_TABLE, games g
                                            WHERE (i.games_id = $game AND g.id = i.games_id AND l.games_locations_id = " . (is_numeric($category[1]) ? $category[1] : 0) . " AND l.games_enemies_id = i.id)
                                            OR (i.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND l.games_locations_id = " . (is_numeric($category[1]) ? $category[1] : 0) . " AND l.games_enemies_id = i.id)
                                            $_WHERE 
                                            " . $this->getOrder('ORDER BY i.name ASC', 'i') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                             FROM $this->table i$_WHERE_TABLE, games g, games_enemies_locations l
                                            WHERE (i.games_id = $game AND g.id = i.games_id AND l.games_locations_id = " . (is_numeric($category[1]) ? $category[1] : 0) . " AND l.games_enemies_id = i.id)
                                            OR (i.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game AND l.games_locations_id = " . (is_numeric($category[1]) ? $category[1] : 0) . " AND l.games_enemies_id = i.id) $_WHERE");
        }else{
            $principal   = $this->Db()->query("SELECT status.*, i.id, i.games_id, i.games_enemies_types_id, i.evasion, i.mag_evasion, i.level, i.bribe, i.monsterArena, i.overkillHp, i.overkillAp, i.scan_en, i.scan_pt, i.sensor_en, i.sensor_pt, i.name, i.move, i.jump, i.image, i.hp, i.mp, i.attack, i.magic_attack, i.defense, i.magic_defense, i.dexterity, i.percentual_defense, i.luck, i.attacks, i.absorbs, i.block, i.resist, i.vulnerable, i.imune, i.ap, i.gil, i.speed, i.spirit, i.strength, i.drop_card, i.observacao, games_magics_id, games_skills_id, skills.title as skill, magics.title as magic, CONCAT('" . $this->getSite('url_api') . "', icon_f2.folder, icon_f2.title) as url_icon, case when i.level_formula IS NULL or i.level_formula = ''
                                                then i.exp
                                                else CONCAT(i.exp, ' <span data-type=\"formula\">(', i.level_formula, ')</span>')
                                                end as exp, CONCAT('" . $this->getSite('url_api') . "', icon_f.folder, icon_f.title) as url_image, 'something' as link
                                            FROM $this->table i
                                            LEFT JOIN files as icon_f ON i.image = icon_f.id
                                            LEFT JOIN games_magics as magics ON i.games_magics_id = magics.id
                                            LEFT JOIN games_skills as skills ON i.games_skills_id = skills.id
                                            LEFT JOIN files as icon_f2 ON i.icon = icon_f2.id
                                            LEFT JOIN games_enemies_status_properties as status ON status.games_enemies_id = i.id$_WHERE_TABLE
                                            WHERE i.games_id = $game
                                            $_WHERE 
                                            AND i.games_enemies_types_id = " . (is_numeric($category) ? $category : 0) . "
                                            " . $this->getOrder('ORDER BY i.name ASC', 'i') . "
                                            LIMIT  $inicio, $pageSize");

            $total    = $this->Db()->query("SELECT COUNT(*) as total
                                            FROM $this->table i$_WHERE_TABLE, games g
                                            WHERE (i.games_id = $game AND g.id = i.games_id)
                                            OR (i.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)
                                            AND games_enemies_types_id = " . (is_numeric($category) ? $category : 0) . " $_WHERE");
        }

        $retorno['list']   = $principal->fetchAll(\PDO::FETCH_ASSOC);
        // print_r($retorno['list']); die();
        $retorno['count']  = $total->fetchAll(\PDO::FETCH_ASSOC);

        if(isset($retorno['count'][0])){
            $retorno['count'] = $retorno['count'][0];
        }else{
            $retorno['count'] = 0;
        }
        // print_r($retorno);
        // die();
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
    

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(a.id) as total 
                                        FROM $this->table a, games g 
                                        WHERE (a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }

    public function getFindLocationsByEnemy($enemy){
        $locations   = $this->Db()->query("SELECT l.title, l.id FROM games_enemies_locations f, games_locations l WHERE f.games_locations_id =  l.id AND f.games_enemies_id = " . $enemy);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getLevels($enemy){
        //todo: pegar todos os dados (draws, itens drops, skills list) junto com os levels. Em um foreach filtrar todos que se repetem e em que level começam a se alterar e listar apenas os leveis onde 
        //existem alterações.
        $locations   = $this->Db()->query("SELECT l.* 
                                             FROM games_enemies_level l 
                                            WHERE l.games_enemies_id = " . $enemy . "
                                              AND (hp > 0 OR str > 0 OR vit > 0 OR mag > 0 OR spr > 0 OR spd > 0 OR eva > 0)  
                                         ORDER BY level ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getLevelsInfos($enemy){
        //todo: pegar todos os dados (draws, itens drops, skills list) junto com os levels. Em um foreach filtrar todos que se repetem e em que level começam a se alterar e listar apenas os leveis onde 
        //existem alterações.
        
        $locations   = $this->Db()->query("SELECT i_d.title as item_drop, 
                                                  id.games_itens_id as item_drop_id,
                                                  i_st.title as item_steal, 
                                                  ist.games_itens_id as item_steal_id,
                                                  m.title as magic, 
                                                  md.games_magics_id as magic_id,
                                                  s.name as summon, 
                                                  s.id = sd.games_summons_id as summon_id, l.level

                                            FROM games_enemies_level l 
                                            LEFT OUTER JOIN games_enemies_level_itens_drop id ON l.id = id.games_enemies_level_id
                                            LEFT OUTER JOIN games_enemies_level_itens_steal ist ON l.id = ist.games_enemies_level_id
                                            LEFT OUTER JOIN games_enemies_level_magics_draw md ON l.id = md.games_enemies_level_id
                                            LEFT OUTER JOIN games_enemies_level_summons_draw sd ON l.id = sd.games_enemies_level_id

                                            LEFT OUTER JOIN games_itens i_d ON i_d.id = id.games_itens_id
                                            LEFT OUTER JOIN games_itens i_st ON i_st.id = ist.games_itens_id
                                            LEFT OUTER JOIN games_magics m ON m.id = md.games_magics_id
                                            LEFT OUTER JOIN games_summons s ON s.id = sd.games_summons_id
                                            WHERE l.games_enemies_id = " . $enemy . " 
                                         ORDER BY l.level ASC");
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDrops($enemy){
        $sql         = "SELECT e.id, wd.games_weapons_id as weapon_id_drop, w.title as weapon_drop, 
                               id.games_itens_id as item_id_drop, i.title as item_drop, 
                               ard.games_armors_id as armor_id_drop, ar.name as armor_drop, 
                               ad.games_accessories_id as accessory_id_drop, a.title as accessory_drop,
                               ws.games_weapons_id as weapon_id_steal, w_st.title as weapon_steal, 
                               ist.games_itens_id as item_id_steal, i_st.title as item_steal, 
                               ars.games_armors_id as armor_id_steal, ar_st.name as armor_steal, 
                               ast.games_accessories_id as accessory_id_steal, a_st.title as accessory_steal,
                               wm.games_weapons_id as weapon_id_morph, w_m.title as weapon_morph, 
                               im.games_itens_id as item_id_morph, i_m.title as item_morph, 
                               arm.games_armors_id as armor_id_morph, ar_m.name as armor_morph, 
                               am.games_accessories_id as accessory_id_morph, a_m.title as accessory_morph
                            FROM games_enemies e
                            LEFT OUTER JOIN games_enemies_weapons_drop wd ON wd.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_itens_drop id ON id.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_armors_drop ard ON ard.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_accessories_drop ad ON ad.games_enemies_id = e.id
                            LEFT OUTER JOIN games_weapons w ON wd.games_weapons_id = w.id
                            LEFT OUTER JOIN games_itens i ON id.games_itens_id = i.id
                            LEFT OUTER JOIN games_armors ar ON ard.games_armors_id = ar.id
                            LEFT OUTER JOIN games_accessories a ON ad.games_accessories_id = a.id

                            LEFT OUTER JOIN games_enemies_weapons_steal ws ON ws.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_itens_steal ist ON ist.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_armors_steal ars ON ars.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_accessories_steal ast ON ast.games_enemies_id = e.id
                            LEFT OUTER JOIN games_weapons w_st ON ws.games_weapons_id = w_st.id
                            LEFT OUTER JOIN games_itens i_st ON ist.games_itens_id = i_st.id
                            LEFT OUTER JOIN games_armors ar_st ON ars.games_armors_id = ar_st.id
                            LEFT OUTER JOIN games_accessories a_st ON ast.games_accessories_id = a_st.id

                            LEFT OUTER JOIN games_enemies_weapons_morph wm ON wm.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_itens_morph im ON im.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_armors_morph arm ON arm.games_enemies_id = e.id
                            LEFT OUTER JOIN games_enemies_accessories_morph am ON am.games_enemies_id = e.id
                            LEFT OUTER JOIN games_weapons w_m ON wm.games_weapons_id = w_m.id
                            LEFT OUTER JOIN games_itens i_m ON im.games_itens_id = i_m.id
                            LEFT OUTER JOIN games_armors ar_m ON arm.games_armors_id = ar_m.id
                            LEFT OUTER JOIN games_accessories a_m ON am.games_accessories_id = a_m.id

                            WHERE e.id = " . $enemy; 
        $locations   = $this->Db()->query($sql);
        $retorno     = $locations->fetchAll(\PDO::FETCH_ASSOC);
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
