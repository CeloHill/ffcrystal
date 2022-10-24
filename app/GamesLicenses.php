<?php

namespace App;

use App\Init\Init;

class GamesLicenses extends Init{

    private $table = 'games_licenses';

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

    public function getCategories($game){
      $categorias   = $this->Db()->query("SELECT id, title FROM games_licenses_categories WHERE games_id = $game ORDER BY title ASC");
      $retorno      = $categorias->fetchAll(\PDO::FETCH_ASSOC);
      return $retorno;
    }

    public function getLicensesByGame($game, $category = null, $query = null, $pageSize = QTDPORPAGINA, $filter = null)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }

        $_WHERE = '';

        // echo $query; die();

        if(!empty($query)){
          if(is_array($query)){
            foreach($query as $k => $q){
              $_WHERE .= " AND $k = '$q'";
            }
          }else{
            $_WHERE = " AND (l.`title` LIKE '%" . $query . "%' 
                         OR l.boards LIKE '%" . $query . "%' 
                         OR l.unlock LIKE '%" . $query . "%'";
            $_WHERE .= ")";
          }
        }
        // print_r($category);
        if(!empty($category)){
          $_WHERE = ' AND games_licenses_categories_id = ' . $category;
        }

        $_WHERE_FILTER = '';
        if(!empty($filter)){
            $_WHERE_FILTER .= $filter;
        }

        $sql       = "SELECT l.*, ct.title as category
                        FROM $this->table l
                        LEFT JOIN games_licenses_categories as ct ON l.games_licenses_categories_id = ct.id
                        WHERE l.games_id = $game $_WHERE $_WHERE_FILTER
                        ORDER BY l.`title` ASC
                        LIMIT  $inicio, $pageSize";

        $total    = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table l 
                                        WHERE games_id = $game $_WHERE $_WHERE_FILTER");

        $principal         = $this->Db()->query($sql);
        $retorno['list']   = $principal->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['count']  = $total->fetchAll(\PDO::FETCH_ASSOC)[0];
        return $retorno;
    }

    public function getLicenseById($id)
    {
      // print_r($id);      
      $sql         = "SELECT l.*, ct.title as category 
                      FROM $this->table l 
                      LEFT JOIN games_licenses_categories as ct ON l.games_licenses_categories_id = ct.id
                      WHERE l.id = $id";

      $local     = $this->Db()->query($sql);
      $retorno   = $local->fetchAll(\PDO::FETCH_ASSOC);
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
