<?php

namespace App;

use App\Init\Init;

class Updates extends Init{

    private $table = 'updates';

    public function get()
    {
        $sql       = "SELECT a.users_id, a.vars, a.created_at, t.message, a.link, a.img, a.icon, t.name, a.id, a.fk, a.fk_table 
                      FROM updates a, updates_templates t 
                      WHERE a.updates_templates_id = t.id 
                      AND (users_id = 0 OR users_id = '" . $_SESSION['users_id'] . "')
                      ORDER BY a.created_at DESC LIMIT 0, 10";
        $registros = $this->Db()->query($sql);
        $retorno   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function add($template, $vars, $href, $img='', $icon='', $usuario = 0, $tabela = '', $id = '')
    {
        $sql = "INSERT INTO  updates(updates_templates_id, users_id, vars, link, img, icon, fk_table, fk, created_at) VALUES ($template, $usuario, '" . json_encode($vars) . "', '$href', '$img', '$icon', '$tabela', '$id', NOW())";
        $insert  = $this->Db()->prepare($sql);
        return $insert->execute();
    }

    public function remove($template, $table, $id, $usuario)
    {
        $sql    = "DELETE FROM updates WHERE updates_templates_id = $template AND users_id = " . $usuario . " AND fk_table = '$table' AND fk = $id";
        $remove = $this->Db()->prepare($sql);
        return $remove->execute();
    }

    public function read()
    {
        $sql       = "SELECT a.users_id, a.vars, a.created_at, t.message, a.link, a.img, a.icon, t.name, a.id, a.fk, a.fk_table 
                      FROM updates a, updates_templates t 
                      WHERE a.updates_templates_id = t.id 
                      AND (users_id = 0 OR users_id = '" . $_SESSION['users_id'] . "')
                      ORDER BY a.created_at ASC LIMIT 0, 1000";
        $registros = $this->Db()->query($sql);
        $updates   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        foreach($updates as $update){
            $sql = "INSERT INTO updates_reading(updates_id, users_id) VALUES (" . $update['id'] . ", '" . $_SESSION['users_id'] . "')";
            $insert  = $this->Db()->prepare($sql);
            $insert->execute();    
        }

    }

    public function totalNotRead(){
        $sql = "SELECT COUNT(a.id) as qtd 
                FROM updates a 
                LEFT JOIN updates_reading AS ur on a.id = ur.updates_id
                WHERE ur.id IS NULL 
                AND (a.users_id = '" . $_SESSION['users_id'] . "' OR a.users_id = 0)";
        $res = $this->Db()->query($sql);
        $row = $res->fetchAll(\PDO::FETCH_ASSOC);
        return $row[0]['qtd'];
    }
}
