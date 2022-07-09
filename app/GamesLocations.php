<?php

namespace App;

use App\Init\Init;

class GamesLocations extends Init{

    private $table = 'games_locations';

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

    public function getLocationsByGame($game, $category = null, $query = null, $pageSize = 21)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }

        $_WHERE = '';

        if(!empty($query)){
            $_WHERE = " AND (l.`title` LIKE '%" . $query . "%' 
                         OR l.description LIKE '%" . $query . "%' 
                         OR l.body LIKE '%" . $query . "%'";
            $_WHERE .= ")";
        }

        $sql       = "SELECT l.*, CONCAT('" . $this->getSite('url_api') . "', img_file.folder, img_file.title) as  img_list_url 
                        FROM $this->table l
                        LEFT JOIN files as img_file ON l.img = img_file.id
                        WHERE games_id = $game $_WHERE
                        ORDER BY l.`title` ASC
                        LIMIT  $inicio, $pageSize";

        $total    = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table l 
                                        WHERE games_id = $game $_WHERE");

        $principal         = $this->Db()->query($sql);
        $retorno['list']   = $principal->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['count']  = $total->fetchAll(\PDO::FETCH_ASSOC)[0];
        return $retorno;
    }

    public function getLocationById($id)
    {
        $sql         = "SELECT l.*, CONCAT('" . $this->getSite('url_api') . "', img_file.folder, img_file.title) as  img_list_url 
                        FROM $this->table l 
                        LEFT JOIN files as img_file ON l.img = img_file.id
                        WHERE l.id = $id
                        ORDER BY `title` ASC";

        $local     = $this->Db()->query($sql);
        $retorno   = $local->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getWeaponsLocationsBuyByGame($game){
        $sql       = 'SELECT w.icon, w.title, w.price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_weapons_buy b, games_weapons w
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_weapons_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . " ORDER BY w.games_weapons_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getWeaponsBuyByLocation($location){
        $sql       = 'SELECT w.icon, w.title, w.price, l.id as location_id, l.title as local, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_weapons_buy b, games_weapons w
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_weapons_id 
                        AND b.games_locations_id = l.id 
                        AND l.id = ' . $location . " ORDER BY w.games_weapons_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getWeaponsFindByLocation($location){
        $sql       = 'SELECT w.icon, w.title, w.price, l.id as location_id, l.title as local, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_weapons_find b, games_weapons w
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_weapons_id 
                        AND b.games_locations_id = l.id 
                        AND l.id = ' . $location . " ORDER BY w.games_weapons_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItensBuyByLocation($location){
        $sql       = 'SELECT w.icon, w.title, w.price_buy as price, l.id as location_id, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone, (SELECT CONCAT("' . $this->getSite('url_api') . '", fc.folder, fc.title) as icone FROM games_configs cnf LEFT JOIN files as fc ON cnf.icon_itens = fc.id WHERE cnf.games_id = w.games_id) as icone2 
                        FROM games_locations l, games_itens_buy b, games_itens w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_itens_id 
                        AND b.games_locations_id = l.id 
                        AND l.id = ' . $location . " ORDER BY w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItensFindByLocation($location){
        $sql       = 'SELECT w.icon, w.title, w.price_buy as price, l.id as location_id, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone, (SELECT CONCAT("' . $this->getSite('url_api') . '", fc.folder, fc.title) as icone FROM games_configs cnf LEFT JOIN files as fc ON cnf.icon_itens = fc.id WHERE cnf.games_id = w.games_id) as icone2 
                        FROM games_locations l, games_itens_find b, games_itens w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_itens_id 
                        AND b.games_locations_id = l.id 
                        AND l.id = ' . $location . " ORDER BY w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getEnemiesByLocation($location){
        $sql       = 'SELECT w.*, l.id as location_id, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as image_url
                        FROM games_locations l, games_enemies_locations b, games_enemies w 
                        LEFT JOIN files as f ON w.image = f.id 
                        WHERE w.id = b.games_enemies_id 
                        AND b.games_locations_id = l.id 
                        AND l.id = ' . $location . " ORDER BY w.name ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getArmorsBuyByLocation($location){
        $sql       = 'SELECT w.icon, w.name as title, w.price, l.id as location_id, w.id as url_id, IF(w.icon > 0, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title), CONCAT("' . $this->getSite('url_api') . '", f2.folder, f2.title)) as icone, (SELECT CONCAT("' . $this->getSite('url_api') . '", fc.folder, fc.title) as icone FROM games_configs cnf LEFT JOIN files as fc ON cnf.icon_armors = fc.id WHERE cnf.games_id = w.games_id) as icone2 
                        FROM games_locations l, games_armors_buy b, games_armors w
                        LEFT JOIN games_armors_categories as c ON w.games_armors_categories_id = c.id
                        LEFT JOIN files as f ON w.icon = f.id
                        LEFT JOIN files as f2 ON c.icon = f2.id
                        WHERE w.id = b.games_armors_id
                        AND b.games_locations_id = l.id
                        AND l.id = ' . $location . " ORDER BY w.games_armors_categories_id ASC, w.name ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getArmorsFindByLocation($location){
        $sql       = 'SELECT w.icon, w.name as title, w.price, l.id as location_id, w.id as url_id, IF(w.icon > 0, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title), CONCAT("' . $this->getSite('url_api') . '", f2.folder, f2.title)) as icone, (SELECT CONCAT("' . $this->getSite('url_api') . '", fc.folder, fc.title) as icone FROM games_configs cnf LEFT JOIN files as fc ON cnf.icon_armors = fc.id WHERE cnf.games_id = w.games_id) as icone2 
                        FROM games_locations l, games_armors_find b, games_armors w
                        LEFT JOIN games_armors_categories as c ON w.games_armors_categories_id = c.id
                        LEFT JOIN files as f ON w.icon = f.id
                        LEFT JOIN files as f2 ON c.icon = f2.id
                        WHERE w.id = b.games_armors_id
                        AND b.games_locations_id = l.id
                        AND l.id = ' . $location . " ORDER BY w.games_armors_categories_id ASC, w.name ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getMagicsBuyByLocation($location){
        $sql       = 'SELECT w.title, w.price, l.id as location_id, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_magics_buy b, games_magics w, games_magics_categories c
                        LEFT JOIN files as f ON c.icon = f.id 
                        WHERE w.id = b.games_magics_id 
                        AND b.games_locations_id = l.id 
                        AND w.games_magics_categories_id = c.id
                        AND l.id = ' . $location . " ORDER BY w.games_magics_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    public function getMagicsFindByLocation($location){
        $sql       = 'SELECT w.title, w.price, l.id as location_id, w.id as url_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_magics_find b, games_magics w, games_magics_categories c
                        LEFT JOIN files as f ON c.icon = f.id 
                        WHERE w.id = b.games_magics_id 
                        AND b.games_locations_id = l.id 
                        AND w.games_magics_categories_id = c.id
                        AND l.id = ' . $location . " ORDER BY w.games_magics_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getWeaponsLocationsFindByGame($game){
        $sql       = 'SELECT w.icon, w.title, w.price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_weapons_find b, games_weapons w
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_weapons_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . " ORDER BY w.games_weapons_categories_id ASC, w.title ASC";
        $weapons   = $this->Db()->query($sql);
        $retorno   = $weapons->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getArmorsLocationsBuyByGame($game){
        $sql       = 'SELECT w.icon, w.name as title, w.price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_armors_buy b, games_armors w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_armors_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . " ORDER BY w.games_armors_categories_id ASC, w.name ASC";
        $armors   = $this->Db()->query($sql);
        $retorno   = $armors->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getArmorsLocationsFindByGame($game){
        $sql       = 'SELECT w.icon, w.name as title, w.price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone 
                        FROM games_locations l, games_armors_find b, games_armors w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_armors_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . " ORDER BY w.games_armors_categories_id ASC, w.name ASC";
        $armors   = $this->Db()->query($sql);
        $retorno   = $armors->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItemsLocationsBuyByGame($game){
        $sql       = 'SELECT w.icon, w.title, w.price_buy as price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone  
                        FROM games_locations l, games_itens_buy b, games_itens w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_itens_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . " ORDER BY w.title ASC";
        $itens     = $this->Db()->query($sql);
        $retorno   = $itens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getItemsLocationsFindByGame($game){
        $sql       = 'SELECT w.icon, w.title, w.price_buy as price, l.id as location_id, CONCAT("' . $this->getSite('url_api') . '", f.folder, f.title) as icone  
                        FROM games_locations l, games_itens_find b, games_itens w 
                        LEFT JOIN files as f ON w.icon = f.id 
                        WHERE w.id = b.games_itens_id 
                        AND b.games_locations_id = l.id 
                        AND l.games_id = ' . $game . ' ORDER BY w.title ASC';
        $itens     = $this->Db()->query($sql);
        $retorno   = $itens->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function crystalLocation($id){
        $locations     = $this->Db()->query("SELECT l.id as Id, l.title as Name, l.body as Body, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as Image
                                             FROM $this->table l
                                             LEFT JOIN files as f ON l.img = f.id
                                             WHERE l.id = $id");
        $retorno       = $locations->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function countByGame($game){
        $count   = $this->Db()->query("SELECT COUNT(id) as total FROM $this->table WHERE games_id = $game");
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
