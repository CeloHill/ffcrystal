<?php

namespace App;

use App\Init\Init;

class Files extends Init{

    private $table = 'files';

    public function getDataById($id, $fields = '')
    {
        if(empty($fields)){
            $data    = $this->Db()->query("SELECT * FROM $this->table WHERE id = " . $id);
        }else{
            $data    = $this->Db()->query("SELECT $fields FROM $this->table WHERE id = " . $id);
        }

        $retorno = $data->fetchAll(\PDO::FETCH_ASSOC);    
        return isset($retorno[0]) ? $retorno[0] : '';
    }

    public function getLastId(){
        $data    = $this->Db()->query("SELECT * FROM files ORDER BY id DESC");
        $retorno = $data->fetchAll(\PDO::FETCH_ASSOC);    
        return isset($retorno[0]) ? $retorno[0] : '';

    }

    public function saveImage($name, $originalName, $folder, $extension, $size){
        $sql = 'INSERT INTO files(users_id, files_types_id, title, original_title, folder, description, extension, active, size, created_at) VALUES (' . $_SESSION['users_id'] . ', 1, "' . $name . '", "' . $originalName . '", "' . $folder . '", "", "' . $extension . '", 1, "' . $size . '", NOW())';
        $insert  = $this->Db()->prepare($sql);
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
  
    }

    public function getGaleriaByCharacter($char, $game = '')
    {
        // echo "SELECT f.*, CONCAT('" . $this->getSite('url') . "', f.folder, f.title) as img_url_full FROM $this->table f, files_games_characters c WHERE c.games_characters_id = " . $char; die();
        $data    = $this->Db()->query("SELECT f.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img_url_full FROM $this->table f, files_games_characters c WHERE c.files_id = f.id AND  c.games_characters_id = " . $char);
        $retorno = $data->fetchAll(\PDO::FETCH_ASSOC);    

        return $retorno;
    }

    public function getCategories($game){
        $cat   = $this->Db()->query("SELECT p.id, p.title, p.icon, COUNT(g.id) as total
                                        FROM files_path p
                                        LEFT JOIN files_games as g ON g.files_path_id = p.id
                                        WHERE g.games_id = $game
                                        GROUP BY p.title
                                        ORDER BY `title` ASC 
                                        LIMIT 0 , 30");
        $retorno       = $cat->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getGaleriaByGame($game = '', $pageSize=21, $filter = [])
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        
        $_WHERE = '';
        $_WHERE_TABLE = '';

        if(defined('CATEGORIA')){
            $_WHERE .= ' AND g.files_path_id = ' . CATEGORIA;
        }

        if(!empty($query)){
            $_WHERE .= " AND g.title LIKE '%" . $query . "%'";
        }
        if(count($filter) > 0){
            $_WHERE_TABLE .= $filter[0]['table'];
            $_WHERE       .= $filter[0]['where'];
        }

        $sql     = "SELECT f.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img_url_full 
                    FROM $this->table f, files_games g $_WHERE_TABLE
                    WHERE g.files_id = f.id 
                    AND  g.games_id =  $game $_WHERE
                    ORDER BY f.id DESC
                    LIMIT $inicio, $pageSize";

        $registros  = $this->Db()->query($sql);
        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table f, files_games g $_WHERE_TABLE
                                        WHERE g.files_id = f.id 
                                        AND  g.games_id = $game $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;        
    }
}
